<?php

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Rule;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use App\Http\Controllers\Api\AuthController;
use App\Models\Questionnaire;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

// Wrap EVERYTHING in web middleware
Route::middleware(['web'])->group(function () {

    // Landing page (public home page)
    Route::get('/', function () {
        return Inertia::render('Welcome');
    })->name('home');

    // Login page
    Route::get('/login', function () {
        return Inertia::render('Auth/Login');
    })->name('login');

    // Login & Register POST
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Register page
    Route::get('/register', function () {
        return Inertia::render('Auth/Register', [
            'organizations' => \App\Models\Organization::orderBy('name')->get(['id', 'name'])
        ]);
    })->name('register');

    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    // Protected routes with Sanctum
    Route::middleware(['auth:sanctum'])->group(function () {
        
        // Dashboard redirect - COMPLETE with all data
        Route::get('/dashboard', function () {
            $user = auth()->user();
            $user->load('role');
            
            $userData = [
                'id' => $user->id,
                'username' => $user->username,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'role' => $user->role->slug ?? 'student',
                'is_active' => $user->is_active,
            ];

            if ($user->isAdministrator()) {
                // Admin Dashboard Data
                $stats = [
                    'total_users' => \App\Models\User::count(),
                    'active_students' => \App\Models\User::whereHas('role', function($q) {
                        $q->where('slug', 'student');
                    })->where('is_active', true)->count(),
                    'active_examiners' => \App\Models\User::whereHas('role', function($q) {
                        $q->where('slug', 'examiner');
                    })->where('is_active', true)->count(),
                    'total_questionnaires' => \App\Models\Questionnaire::count(),
                ];
                
                $recentUsers = \App\Models\User::with('role')
                    ->latest()
                    ->take(5)
                    ->get()
                    ->map(function($u) {
                        return [
                            'id' => $u->id,
                            'first_name' => $u->first_name,
                            'last_name' => $u->last_name,
                            'email' => $u->email,
                            'role' => $u->role->slug ?? 'student',
                            'is_active' => $u->is_active,
                            'created_at' => $u->created_at,
                        ];
                    });
                
                return Inertia::render('Admin/Dashboard', [
                    'user' => $userData,
                    'stats' => $stats,
                    'recentUsers' => $recentUsers,
                ]);
            }

            if ($user->isExaminer()) {
                // Examiner Dashboard Data
                $stats = [
                    'total_questionnaires' => \App\Models\Questionnaire::where('created_by', $user->id)->count(),
                    'total_questions' => \App\Models\Question::where('created_by', $user->id)->count(),
                    'pending_grading' => \App\Models\Attempt::whereHas('questionnaire', function($q) use ($user) {
                        $q->where('created_by', $user->id);
                    })->where('status', 'completed')->whereNull('total_score')->count(),
                    'active_students' => \App\Models\User::whereHas('role', function($q) {
                        $q->where('slug', 'student');
                    })->where('is_active', true)->count(),
                ];
                
                $recentActivities = \App\Models\Attempt::whereHas('questionnaire', function($q) use ($user) {
                        $q->where('created_by', $user->id);
                    })
                    ->with('user', 'questionnaire')
                    ->latest()
                    ->take(10)
                    ->get()
                    ->map(function($a) {
                        $qTitle = $a->questionnaire?->title ?? 'Unknown';
                        return [
                            'id' => $a->id,
                            'description' => "{$a->user->first_name} {$a->user->last_name} submitted '{$qTitle}'",
                            'type' => 'submission',
                            'created_at' => $a->completed_at ?? $a->updated_at,
                        ];
                    });
                
                return Inertia::render('Examiner/Dashboard', [
                    'user' => $userData,
                    'stats' => $stats,
                    'recentActivities' => $recentActivities,
                ]);
            }

            // Student Dashboard Data
            $questionnaires = \App\Models\Questionnaire::when($user->organization_id, function ($query) use ($user) {
                    $query->where(function ($q) use ($user) {
                        $q->where('organization_id', $user->organization_id)
                          ->orWhereNull('organization_id');
                    });
                })
                ->whereHas('assignments', function ($query) use ($user) {
                    $query->where('user_id', $user->id)
                          ->where(function ($q) {
                              $q->whereNull('due_date')
                                ->orWhere('due_date', '>', now());
                          });
                })
                ->with(['assignments' => function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                }])
                ->withCount('questions')
                ->get()
                ->map(function ($q) use ($user) {
                    $maxAttempts = $q->allowed_attempts ?? 1;
                    
                    $attemptsQuery = \App\Models\Attempt::where('user_id', $user->id)
                        ->where('questionnaire_id', $q->id);

                    if ($q->available_from) {
                        $attemptsQuery->where('created_at', '>=', $q->available_from);
                    }

                    $hasInProgress = (clone $attemptsQuery)->where('status', 'in_progress')->exists();

                    $completedAttemptsCount = (clone $attemptsQuery)->where('status', 'completed')->count();

                    $attemptsUsed = $completedAttemptsCount + ($hasInProgress ? 1 : 0);
                    
                    $now = now();
                    if ($q->status !== 'published') {
                        $availabilityStatus = 'draft';
                    } elseif ($q->available_from && $now->lt($q->available_from)) {
                        $availabilityStatus = 'upcoming';
                    } elseif ($q->available_until && $now->gt($q->available_until)) {
                        $availabilityStatus = 'closed';
                    } else {
                        $availabilityStatus = 'available';
                    }
                    
                    $isAvailable = $availabilityStatus === 'available';
                    
                    $hasPassed = (clone $attemptsQuery)->where('status', 'completed')
                        ->where('passed', true)
                        ->exists();

                    $canAttempt = ($hasInProgress || (!$hasPassed && $completedAttemptsCount < $maxAttempts)) && $isAvailable;

                    $assignment = $q->assignments->first();
                    $dueDate = $assignment?->due_date;

                    return [
                        'id' => $q->id,
                        'title' => $q->title,
                        'description' => $q->description,
                        'total_questions' => $q->questions_count,
                        'time_limit_minutes' => $q->time_limit_minutes ?? 30,
                        'max_attempts' => $maxAttempts,
                        'attempts_used' => $attemptsUsed,
                        'can_attempt' => $canAttempt,
                        'has_in_progress' => $hasInProgress,
                        'is_available' => $isAvailable,
                        'availability_status' => $availabilityStatus,
                        'available_from' => $q->available_from ? $q->available_from->toIso8601String() : null,
                        'available_until' => $q->available_until ? $q->available_until->toIso8601String() : null,
                        'has_attempts' => $completedAttemptsCount > 0,
                        'due_date' => $dueDate ? $dueDate->toIso8601String() : null,
                    ];
                });
            
            $completedAttempts = \App\Models\Attempt::where('user_id', $user->id)
                ->where('status', 'completed')
                ->with(['questionnaire.questions.options'])
                ->orderBy('completed_at', 'desc')
                ->get();
            
            $visibleScores = $completedAttempts->map(function ($attempt) {
                return $attempt->results_published ? ($attempt->total_score ?? $attempt->auto_score) : null;
            })->filter(function ($score) {
                return !is_null($score);
            });

            $stats = [
                'total_questionnaires' => $questionnaires->count(),
                'completed' => $completedAttempts->count(),
                'average_score' => $visibleScores->count() > 0 ? round($visibleScores->average(), 2) : 0,
            ];
            
            $recentResults = $completedAttempts->take(5)->map(function ($attempt) {
                $q = $attempt->questionnaire;
                $showScore = $attempt->results_published;
                
                $questionsReview = [];
                if ($showScore && $q) {
                    $progressData = json_decode($attempt->progress_data, true) ?? [];
                    $responses = $progressData['responses'] ?? [];
                    
                    foreach ($q->questions as $question) {
                        $userResponse = $responses[$question->id] ?? null;
                        $points = (float)($question->pivot->points_override ?? $question->points ?? 1);
                        $pointsEarned = 0.0;
                        $selectedOptionIds = [];
                        $textResponse = '';
                        $isCorrect = false;
                        
                        if ($question->type === 'single_choice' || $question->type === 'multiple_choice') {
                            if ($userResponse && isset($userResponse['selected_options'])) {
                                $selectedOptionIds = array_map('intval', $userResponse['selected_options']);
                                $correctOptionIds = $question->options->where('is_correct', true)->pluck('id')->map('intval')->toArray();
                                
                                if ($question->type === 'single_choice') {
                                    if (isset($selectedOptionIds[0]) && in_array($selectedOptionIds[0], $correctOptionIds, true)) {
                                        $pointsEarned = $points;
                                        $isCorrect = true;
                                    }
                                } else {
                                    // Multiple choice
                                    $scoringMode = $question->multiple_choice_scoring ?? 'per_option';
                                    if ($scoringMode === 'all_or_nothing') {
                                        sort($selectedOptionIds);
                                        sort($correctOptionIds);
                                        if ($selectedOptionIds === $correctOptionIds) {
                                            $pointsEarned = $points;
                                            $isCorrect = true;
                                        }
                                    } else {
                                        $correctCount = count(array_intersect($selectedOptionIds, $correctOptionIds));
                                        $incorrectCount = count(array_diff($selectedOptionIds, $correctOptionIds));
                                        $totalOptions = count($correctOptionIds);
                                        
                                        if ($totalOptions > 0 && $incorrectCount === 0) {
                                            $pointsEarned = ($correctCount / $totalOptions) * $points;
                                            if (abs($pointsEarned - $points) < 0.001) {
                                                $isCorrect = true;
                                            }
                                        }
                                    }
                                }
                            }
                        } elseif ($question->type === 'free_text') {
                            $textResponse = $userResponse['text_response'] ?? '';
                            $pointsEarned = (float)($userResponse['manual_score'] ?? 0.0);
                            if (abs($pointsEarned - $points) < 0.001) {
                                $isCorrect = true;
                            }
                        }
                        
                        $questionsReview[] = [
                            'id' => $question->id,
                            'type' => $question->type,
                            'text' => $question->text,
                            'points' => $points,
                            'points_earned' => round($pointsEarned, 2),
                            'is_correct' => $isCorrect,
                            'options' => $question->options->map(function ($opt) {
                                return [
                                    'id' => $opt->id,
                                    'text' => $opt->text,
                                    'is_correct' => (bool)$opt->is_correct,
                                ];
                            })->values()->toArray(),
                            'selected_options' => $selectedOptionIds,
                            'text_response' => $textResponse,
                            'reference_answer' => $question->reference_answer ?? '',
                        ];
                    }
                }
                
                return [
                    'id' => $attempt->id,
                    'questionnaire_title' => $q?->title ?? 'Unknown',
                    'score' => $showScore ? round($attempt->total_score ?? $attempt->auto_score, 2) : null,
                    'completed_at' => $attempt->completed_at,
                    'status' => $showScore ? ($attempt->passed ? 'passed' : 'failed') : 'pending',
                    'results_published' => (bool)$showScore,
                    'questions_review' => $questionsReview,
                ];
            });
            
            return Inertia::render('Student/Dashboard', [
                'user' => $userData,
                'availableQuestionnaires' => $questionnaires,
                'recentResults' => $recentResults,
                'stats' => $stats,
            ]);
        })->name('dashboard');

        // Compatibility redirect for legacy edit paths
        Route::get('/questionnaires/{id}/edit', function ($id) {
            return redirect()->to("/examiner/questionnaires/{$id}/edit");
        });

        // Student Routes
        Route::prefix('student')->name('student.')->middleware(['role:student'])->group(function () {
            Route::get('/dashboard', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'student',
                    'is_active' => $user->is_active,
                ];
                
                // Fetch questionnaires assigned to the student
                $questionnaires = \App\Models\Questionnaire::when($user->organization_id, function ($query) use ($user) {
                        $query->where(function ($q) use ($user) {
                            $q->where('organization_id', $user->organization_id)
                                  ->orWhereNull('organization_id');
                        });
                    })
                    ->whereHas('assignments', function ($query) use ($user) {
                        $query->where('user_id', $user->id)
                              ->where(function ($q) {
                                  $q->whereNull('due_date')
                                    ->orWhere('due_date', '>', now());
                              });
                    })
                    ->with(['assignments' => function ($query) use ($user) {
                        $query->where('user_id', $user->id);
                    }])
                    ->withCount('questions')
                    ->get()
                    ->map(function ($q) use ($user) {
                        $maxAttempts = $q->allowed_attempts ?? 1;
                        
                        $attemptsQuery = \App\Models\Attempt::where('user_id', $user->id)
                            ->where('questionnaire_id', $q->id);

                        if ($q->available_from) {
                            $attemptsQuery->where('created_at', '>=', $q->available_from);
                        }

                        $hasInProgress = (clone $attemptsQuery)->where('status', 'in_progress')->exists();

                        $completedAttemptsCount = (clone $attemptsQuery)->where('status', 'completed')->count();

                        $attemptsUsed = $completedAttemptsCount + ($hasInProgress ? 1 : 0);
                        
                        $now = now();
                        if ($q->status !== 'published') {
                            $availabilityStatus = 'draft';
                        } elseif ($q->available_from && $now->lt($q->available_from)) {
                             $availabilityStatus = 'upcoming';
                        } elseif ($q->available_until && $now->gt($q->available_until)) {
                            $availabilityStatus = 'closed';
                        } else {
                            $availabilityStatus = 'available';
                        }
                        
                        $isAvailable = $availabilityStatus === 'available';
                        
                        $hasPassed = (clone $attemptsQuery)->where('status', 'completed')
                            ->where('passed', true)
                            ->exists();

                        $canAttempt = ($hasInProgress || (!$hasPassed && $completedAttemptsCount < $maxAttempts)) && $isAvailable;

                        $assignment = $q->assignments->first();
                        $dueDate = $assignment?->due_date;

                        return [
                            'id' => $q->id,
                            'title' => $q->title,
                            'description' => $q->description,
                            'total_questions' => $q->questions_count,
                            'time_limit_minutes' => $q->time_limit_minutes ?? 30,
                            'max_attempts' => $maxAttempts,
                            'attempts_used' => $attemptsUsed,
                            'can_attempt' => $canAttempt,
                            'has_in_progress' => $hasInProgress,
                            'is_available' => $isAvailable,
                            'availability_status' => $availabilityStatus,
                            'available_from' => $q->available_from ? $q->available_from->toIso8601String() : null,
                            'available_until' => $q->available_until ? $q->available_until->toIso8601String() : null,
                            'has_attempts' => $completedAttemptsCount > 0,
                            'due_date' => $dueDate ? $dueDate->toIso8601String() : null,
                        ];
                    });
                
                $completedAttempts = \App\Models\Attempt::where('user_id', $user->id)
                    ->where('status', 'completed')
                    ->with(['questionnaire.questions.options'])
                    ->orderBy('completed_at', 'desc')
                    ->get();
                
                $visibleScores = $completedAttempts->map(function ($attempt) {
                    return $attempt->results_published ? ($attempt->total_score ?? $attempt->auto_score) : null;
                })->filter(function ($score) {
                    return !is_null($score);
                });

                $stats = [
                    'total_questionnaires' => $questionnaires->count(),
                    'completed' => $completedAttempts->count(),
                    'average_score' => $visibleScores->count() > 0 ? round($visibleScores->average(), 2) : 0,
                ];
                
                $recentResults = $completedAttempts->take(5)->map(function ($attempt) {
                    $q = $attempt->questionnaire;
                    $showScore = $attempt->results_published;
                    
                    $questionsReview = [];
                    if ($showScore && $q) {
                        $progressData = json_decode($attempt->progress_data, true) ?? [];
                        $responses = $progressData['responses'] ?? [];
                        
                        foreach ($q->questions as $question) {
                            $userResponse = $responses[$question->id] ?? null;
                            $points = (float)($question->pivot->points_override ?? $question->points ?? 1);
                            $pointsEarned = 0.0;
                            $selectedOptionIds = [];
                            $textResponse = '';
                            $isCorrect = false;
                            
                            if ($question->type === 'single_choice' || $question->type === 'multiple_choice') {
                                if ($userResponse && isset($userResponse['selected_options'])) {
                                    $selectedOptionIds = array_map('intval', $userResponse['selected_options']);
                                    $correctOptionIds = $question->options->where('is_correct', true)->pluck('id')->map('intval')->toArray();
                                    
                                    if ($question->type === 'single_choice') {
                                        if (isset($selectedOptionIds[0]) && in_array($selectedOptionIds[0], $correctOptionIds, true)) {
                                            $pointsEarned = $points;
                                            $isCorrect = true;
                                        }
                                    } else {
                                        // Multiple choice
                                        $scoringMode = $question->multiple_choice_scoring ?? 'per_option';
                                        if ($scoringMode === 'all_or_nothing') {
                                            sort($selectedOptionIds);
                                            sort($correctOptionIds);
                                            if ($selectedOptionIds === $correctOptionIds) {
                                                $pointsEarned = $points;
                                                $isCorrect = true;
                                            }
                                        } else {
                                            $correctCount = count(array_intersect($selectedOptionIds, $correctOptionIds));
                                            $incorrectCount = count(array_diff($selectedOptionIds, $correctOptionIds));
                                            $totalOptions = count($correctOptionIds);
                                            
                                            if ($totalOptions > 0 && $incorrectCount === 0) {
                                                $pointsEarned = ($correctCount / $totalOptions) * $points;
                                                if (abs($pointsEarned - $points) < 0.001) {
                                                    $isCorrect = true;
                                                }
                                            }
                                        }
                                    }
                                }
                            } elseif ($question->type === 'free_text') {
                                $textResponse = $userResponse['text_response'] ?? '';
                                $pointsEarned = (float)($userResponse['manual_score'] ?? 0.0);
                                if (abs($pointsEarned - $points) < 0.001) {
                                    $isCorrect = true;
                                }
                            }
                            
                            $questionsReview[] = [
                                'id' => $question->id,
                                'type' => $question->type,
                                'text' => $question->text,
                                'points' => $points,
                                'points_earned' => round($pointsEarned, 2),
                                'is_correct' => $isCorrect,
                                'options' => $question->options->map(function ($opt) {
                                    return [
                                        'id' => $opt->id,
                                        'text' => $opt->text,
                                        'is_correct' => (bool)$opt->is_correct,
                                    ];
                                })->values()->toArray(),
                                'selected_options' => $selectedOptionIds,
                                'text_response' => $textResponse,
                                'reference_answer' => $question->reference_answer ?? '',
                            ];
                        }
                    }
                    
                    return [
                        'id' => $attempt->id,
                        'questionnaire_title' => $q?->title ?? 'Unknown',
                        'score' => $showScore ? round($attempt->total_score ?? $attempt->auto_score, 2) : null,
                        'completed_at' => $attempt->completed_at,
                        'status' => $showScore ? ($attempt->passed ? 'passed' : 'failed') : 'pending',
                        'results_published' => (bool)$showScore,
                        'questions_review' => $questionsReview,
                    ];
                });
                
                return Inertia::render('Student/Dashboard', [
                    'user' => $userData,
                    'availableQuestionnaires' => $questionnaires,
                    'recentResults' => $recentResults,
                    'stats' => $stats,
                ]);
            })->name('dashboard');

            // NEW: Questionnaires listing page
            Route::get('/questionnaires', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'student',
                    'is_active' => $user->is_active,
                ];
                
                // Fetch questionnaires assigned to the student
                $questionnaires = \App\Models\Questionnaire::when($user->organization_id, function ($query) use ($user) {
                        $query->where(function ($q) use ($user) {
                            $q->where('organization_id', $user->organization_id)
                                  ->orWhereNull('organization_id');
                        });
                    })
                    ->whereHas('assignments', function ($query) use ($user) {
                        $query->where('user_id', $user->id)
                              ->where(function ($q) {
                                  $q->whereNull('due_date')
                                    ->orWhere('due_date', '>', now());
                              });
                    })
                    ->with(['assignments' => function ($query) use ($user) {
                        $query->where('user_id', $user->id);
                    }])
                    ->withCount('questions')
                    ->get()
                    ->map(function ($q) use ($user) {
                        $maxAttempts = $q->allowed_attempts ?? 1;
                        
                        $attemptsQuery = \App\Models\Attempt::where('user_id', $user->id)
                            ->where('questionnaire_id', $q->id);

                        if ($q->available_from) {
                            $attemptsQuery->where('created_at', '>=', $q->available_from);
                        }

                        $hasInProgress = (clone $attemptsQuery)->where('status', 'in_progress')->exists();

                        $completedAttemptsCount = (clone $attemptsQuery)->where('status', 'completed')->count();

                        $attemptsUsed = $completedAttemptsCount + ($hasInProgress ? 1 : 0);
                        
                        $now = now();
                        if ($q->status !== 'published') {
                            $availabilityStatus = 'draft';
                        } elseif ($q->available_from && $now->lt($q->available_from)) {
                            $availabilityStatus = 'upcoming';
                        } elseif ($q->available_until && $now->gt($q->available_until)) {
                            $availabilityStatus = 'closed';
                        } else {
                            $availabilityStatus = 'available';
                        }
                        
                        $isAvailable = $availabilityStatus === 'available';
                        
                        $hasPassed = (clone $attemptsQuery)->where('status', 'completed')
                            ->where('passed', true)
                            ->exists();

                        $canAttempt = ($hasInProgress || (!$hasPassed && $completedAttemptsCount < $maxAttempts)) && $isAvailable;

                        $assignment = $q->assignments->first();
                        $dueDate = $assignment?->due_date;

                        return [
                            'id' => $q->id,
                            'title' => $q->title,
                            'description' => $q->description,
                            'total_questions' => $q->questions_count,
                            'time_limit_minutes' => $q->time_limit_minutes ?? 30,
                            'max_attempts' => $maxAttempts,
                            'attempts_used' => $attemptsUsed,
                            'can_attempt' => $canAttempt,
                            'has_in_progress' => $hasInProgress,
                            'is_available' => $isAvailable,
                            'availability_status' => $availabilityStatus,
                            'available_from' => $q->available_from ? $q->available_from->toIso8601String() : null,
                            'available_until' => $q->available_until ? $q->available_until->toIso8601String() : null,
                            'has_attempts' => $completedAttemptsCount > 0,
                            'due_date' => $dueDate ? $dueDate->toIso8601String() : null,
                        ];
                    });
                
                return Inertia::render('Student/Questionnaires', [
                    'user' => $userData,
                    'questionnaires' => $questionnaires
                ]);
            })->name('questionnaires');
            
            // NEW: Profile page
            Route::get('/profile', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'student',
                    'is_active' => $user->is_active,
                    'created_at' => $user->created_at,
                ];

                return Inertia::render('Student/Profile', [
                    'user' => $userData,
                ]);
            })->name('profile');

            Route::post('/profile', function (Request $request) {
                $user = auth()->user();
                $request->validate([
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'required|string|max:255',
                    'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
                    'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
                ]);

                $user->update($request->only(['first_name', 'last_name', 'username', 'email']));

                return redirect()->route('student.profile')->with('success', 'Profile updated successfully.');
            })->name('profile.update');

            Route::post('/profile/password', function (Request $request) {
                $user = auth()->user();
                $request->validate([
                    'current_password' => 'required|string',
                    'new_password' => 'required|string|min:8|confirmed',
                ]);

                if (!Hash::check($request->current_password, $user->password)) {
                    return redirect()->route('student.profile')
                        ->withErrors(['current_password' => 'Current password does not match our records.'])
                        ->withInput();
                }

                $user->update([
                    'password' => Hash::make($request->new_password),
                ]);

                return redirect()->route('student.profile')->with('success', 'Password updated successfully.');
            })->name('profile.password');

            // Start attempt route
            Route::post('/attempts/start', function (Request $request) {
                $fail = function (string $message) use ($request) {
                    if ($request->expectsJson() && !$request->header('X-Inertia')) {
                        return response()->json(['message' => $message], 422);
                    }

                    return redirect()->back()->withErrors(['message' => $message]);
                };

                $request->validate([
                    'questionnaire_id' => 'required|exists:questionnaires,id'
                ]);
                
                $user = auth()->user();
                $questionnaire = \App\Models\Questionnaire::find($request->questionnaire_id);

                if (!$questionnaire) {
                    return $fail('The selected questionnaire was not found.');
                }

                if ($questionnaire->organization_id !== null && $user->organization_id !== null && (int)$questionnaire->organization_id !== (int)$user->organization_id) {
                    return $fail('You do not have permission to access this questionnaire.');
                }

                $assignment = \App\Models\QuestionnaireAssignment::where('user_id', $user->id)
                    ->where('questionnaire_id', $questionnaire->id)
                    ->first();

                if (!$assignment) {
                    return $fail('You are not assigned to this questionnaire.');
                }

                if ($assignment->due_date && now()->gt($assignment->due_date)) {
                    return $fail('The due date and time for this assessment has passed.');
                }

                $now = now();
                if ($questionnaire->available_from && $now->lt($questionnaire->available_from)) {
                    return $fail('This questionnaire is not yet available. Available from: ' . $questionnaire->available_from);
                }
                
                if ($questionnaire->available_until && $now->gt($questionnaire->available_until)) {
                    return $fail('This questionnaire is no longer available. Deadline was: ' . $questionnaire->available_until);
                }
                
                if ($questionnaire->status !== 'published') {
                    return $fail('This questionnaire is not currently available.');
                }
                
                $attemptsQuery = \App\Models\Attempt::where('user_id', $user->id)
                    ->where('questionnaire_id', $questionnaire->id);

                if ($questionnaire->available_from) {
                    $attemptsQuery->where('created_at', '>=', $questionnaire->available_from);
                }

                $existingAttempt = (clone $attemptsQuery)->where('status', 'in_progress')->first();

                if ($existingAttempt) {
                    return redirect()->route('student.take-test', $existingAttempt->id);
                }

                $maxAttempts = $questionnaire->allowed_attempts ?? 1;
                $attemptsUsed = (clone $attemptsQuery)->count();

                $hasPassed = (clone $attemptsQuery)->where('status', 'completed')
                    ->where('passed', true)
                    ->exists();

                if ($hasPassed) {
                    return $fail('You have already passed this questionnaire and cannot retake it.');
                }

                if ($attemptsUsed >= $maxAttempts) {
                    return $fail('You have used all ' . $maxAttempts . ' allowed attempt(s) for this questionnaire.');
                }

                $totalAttemptsCount = \App\Models\Attempt::where('user_id', $user->id)
                    ->where('questionnaire_id', $questionnaire->id)
                    ->count();

                $attemptNumber = $totalAttemptsCount + 1;
                
                $attempt = \App\Models\Attempt::create([
                    'user_id' => $user->id,
                    'questionnaire_id' => $questionnaire->id,
                    'attempt_number' => $attemptNumber,
                    'started_at' => now(),
                    'status' => 'in_progress',
                    'progress_data' => json_encode(['current_question_index' => 0, 'responses' => []]),
                ]);
                
                return redirect()->route('student.take-test', $attempt->id);
            })->name('attempts.start');
            
            // Save progress route
            Route::post('/attempts/{attempt}/save-progress', function (Request $request, $attemptId) {
                $attempt = \App\Models\Attempt::findOrFail($attemptId);
                
                if ($attempt->user_id != auth()->id()) {
                    if ($request->header('X-Inertia')) {
                        return redirect()->route('student.dashboard')->withErrors(['error' => 'Unauthorized']);
                    }
                    return response()->json(['error' => 'Unauthorized'], 403);
                }


                
                $progressData = json_decode($attempt->progress_data, true) ?? [];
                $progressData['responses'] = $request->responses;
                $progressData['current_question_index'] = $request->current_question_index;
                
                $attempt->update([
                    'progress_data' => json_encode($progressData),
                ]);
                
                $q = $attempt->questionnaire;
                $timeLimitSeconds = $q->time_limit_minutes * 60;
                $elapsedSeconds = now()->getTimestamp() - $attempt->started_at->getTimestamp();
                $timeRemainingSeconds = max(0, $timeLimitSeconds - $elapsedSeconds);

                $questions = $q->questions->map(function($question) {
                    return [
                        'id' => $question->id,
                        'type' => $question->type,
                        'text' => $question->text,
                        'points' => $question->points,
                        'max_words' => $question->max_words ?? null,
                        'min_words' => $question->min_words ?? null,
                        'options' => $question->options->map(function($opt) {
                            return ['id' => $opt->id, 'text' => $opt->text];
                        })->toArray(),
                    ];
                })->toArray();

                return response()->json([
                    'message' => 'Progress saved successfully',
                    'title' => $q->title,
                    'time_remaining_seconds' => $timeRemainingSeconds,
                    'questions' => $questions,
                ]);
            })->name('attempts.save-progress');
            
            // Complete attempt route
            Route::post('/attempts/{attempt}/complete', function (Request $request, $attemptId) {
                $attempt = \App\Models\Attempt::findOrFail($attemptId);
                
                if ($attempt->user_id != auth()->id()) {
                    if ($request->header('X-Inertia')) {
                        return redirect()->route('student.dashboard')->withErrors(['error' => 'Unauthorized']);
                    }
                    return response()->json(['error' => 'Unauthorized'], 403);
                }


                
                // Calculate score based on responses
                $progressData = json_decode($attempt->progress_data, true) ?? [];
                $responses = $progressData['responses'] ?? [];
                
                $totalScore = 0;
                $maxScore = 0;
                
                if ($attempt->questionnaire && $attempt->questionnaire->questions) {
                    foreach ($attempt->questionnaire->questions as $question) {
                        $maxScore += $question->points ?? 1;
                        $userResponse = $responses[$question->id] ?? null;
                        
                        if ($question->type === 'single_choice' || $question->type === 'multiple_choice') {
                            if ($userResponse && isset($userResponse['selected_options'])) {
                                $correctOptions = $question->options->where('is_correct', true)->pluck('id')->toArray();
                                $selectedOptions = $userResponse['selected_options'];
                                
                                if ($question->type === 'single_choice') {
                                    if (isset($selectedOptions[0]) && (int)$selectedOptions[0] === (int)($correctOptions[0] ?? 0)) {
                                        $totalScore += $question->points ?? 1;
                                    }
                                } else {
                                    // Multiple choice scoring
                                    $selectedOptionIds = array_map('intval', $selectedOptions);
                                    $correctOptionIds = array_map('intval', $correctOptions);
                                    
                                    $scoringMode = $question->multiple_choice_scoring ?? 'per_option';
                                    
                                    if ($scoringMode === 'all_or_nothing') {
                                        sort($selectedOptionIds);
                                        sort($correctOptionIds);
                                        if ($selectedOptionIds === $correctOptionIds) {
                                            $totalScore += $question->points ?? 1;
                                        }
                                    } else {
                                        $correctCount = count(array_intersect($selectedOptionIds, $correctOptionIds));
                                        $incorrectCount = count(array_diff($selectedOptionIds, $correctOptionIds));
                                        $totalOptions = count($correctOptionIds);
                                        
                                        if ($totalOptions > 0 && $incorrectCount === 0) {
                                            $partialScore = ($correctCount / $totalOptions) * ($question->points ?? 1);
                                            $totalScore += $partialScore;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                
                $finalScore = $maxScore > 0 ? ($totalScore / $maxScore) * 100 : 0;
                $passed = $finalScore >= ($attempt->questionnaire?->passing_score ?? 50);
                
                $hasFreeText = $attempt->questionnaire ? $attempt->questionnaire->questions()->where('type', 'free_text')->exists() : false;
                
                $attempt->update([
                    'completed_at' => now(),
                    'status' => 'completed',
                    'auto_score' => round($finalScore, 2),
                    'total_score' => $hasFreeText ? null : round($finalScore, 2),
                    'max_possible_score' => $maxScore,
                    'passed' => $hasFreeText ? false : $passed,
                    'results_published' => !$hasFreeText,
                    'time_spent_seconds' => $request->time_spent_seconds ?? null,
                ]);
                
                // Use POST-Redirect-GET: redirect to results so Inertia performs a GET and renders properly
                return redirect()->route('student.results')->with('success', 'Test submitted successfully! Your score: ' . round($finalScore, 2) . '%');
            })->name('attempts.complete');

            Route::get('/take/{attempt}', function ($attemptId) {
                $user = auth()->user();
                $user->load('role');
                $attempt = \App\Models\Attempt::with(['questionnaire.questions.options'])->findOrFail($attemptId);
                
                if ((int)$attempt->user_id !== (int)$user->id) {
                    return redirect()->route('student.dashboard')->withErrors(['error' => 'Unauthorized access']);
                }

                if ($attempt->status !== 'in_progress') {
                    return redirect()->route('student.dashboard')->withErrors(['error' => 'This attempt is no longer active.']);
                }

                $q = $attempt->questionnaire;
                if ($q && $q->organization_id !== null && $user->organization_id !== null && (int)$q->organization_id !== (int)$user->organization_id) {
                    return redirect()->route('student.dashboard')->withErrors(['error' => 'Unauthorized access']);
                }
                $now = now();
                if ($q) {
                    if ($q->available_from && $now->lt($q->available_from)) {
                        return redirect()->route('student.dashboard')->withErrors(['error' => 'This questionnaire is not yet available.']);
                    }
                    if ($q->available_until && $now->gt($q->available_until)) {
                        return redirect()->route('student.dashboard')->withErrors(['error' => 'This questionnaire is no longer available.']);
                    }
                    if ($attempt->created_at && $q->available_from && $attempt->created_at->lt($q->available_from)) {
                        return redirect()->route('student.dashboard')->withErrors(['error' => 'This attempt is invalid as the quiz timeframe has been reset.']);
                    }
                }

                $assignment = \App\Models\QuestionnaireAssignment::where('user_id', $user->id)
                    ->where('questionnaire_id', $attempt->questionnaire_id)
                    ->first();
                if ($assignment && $assignment->due_date && $now->gt($assignment->due_date)) {
                    return redirect()->route('student.dashboard')->withErrors(['error' => 'The due date and time for this assessment has passed.']);
                }


                
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'student',
                ];
                
                $progressData = json_decode($attempt->progress_data, true) ?? [];
                $responses = $progressData['responses'] ?? [];
                $currentQuestionIndex = $progressData['current_question_index'] ?? 0;
                
                // Attach responses to attempt for the view
                $attempt->responses = $responses;
                $attempt->current_question_index = $currentQuestionIndex;

                // Normalize questionnaire payload to plain arrays the front-end expects
                $q = $attempt->questionnaire;
                $questions = $q->questions->map(function($question) {
                    return [
                        'id' => $question->id,
                        'type' => $question->type,
                        'text' => $question->text,
                        'points' => $question->points,
                        'max_words' => $question->max_words ?? null,
                        'min_words' => $question->min_words ?? null,
                        'options' => $question->options->map(function($opt) {
                            return ['id' => $opt->id, 'text' => $opt->text];
                        })->toArray(),
                    ];
                })->toArray();

                $questionnairePayload = [
                    'id' => $q->id,
                    'title' => $q->title,
                    'time_limit_minutes' => $q->time_limit_minutes,
                    'question_display_mode' => $q->question_display_mode,
                    'questions' => $questions,
                ];
                $timeLimitSeconds = $q->time_limit_minutes * 60;
                $elapsedSeconds = now()->getTimestamp() - $attempt->started_at->getTimestamp();
                $timeRemainingSeconds = max(0, $timeLimitSeconds - $elapsedSeconds);

                return Inertia::render('Student/TakeTest', [
                    'attempt' => $attempt,
                    'questionnaire' => $questionnairePayload,
                    'user' => $userData,
                    'time_remaining_seconds' => $timeRemainingSeconds,
                ]);
            })->name('take-test');

            Route::get('/results', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'student',
                ];
                
                $completedAttempts = \App\Models\Attempt::where('user_id', $user->id)
                    ->where('status', 'completed')
                    ->with(['questionnaire.questions.options'])
                    ->orderBy('completed_at', 'desc')
                    ->get()
                    ->map(function ($attempt) {
                        $q = $attempt->questionnaire;
                        $showScore = $attempt->results_published;
                        
                        $questionsReview = [];
                        if ($showScore && $q) {
                            $progressData = json_decode($attempt->progress_data, true) ?? [];
                            $responses = $progressData['responses'] ?? [];
                            
                            foreach ($q->questions as $question) {
                                $userResponse = $responses[$question->id] ?? null;
                                $points = (float)($question->pivot->points_override ?? $question->points ?? 1);
                                $pointsEarned = 0.0;
                                $selectedOptionIds = [];
                                $textResponse = '';
                                $isCorrect = false;
                                
                                if ($question->type === 'single_choice' || $question->type === 'multiple_choice') {
                                    if ($userResponse && isset($userResponse['selected_options'])) {
                                        $selectedOptionIds = array_map('intval', $userResponse['selected_options']);
                                        $correctOptionIds = $question->options->where('is_correct', true)->pluck('id')->map('intval')->toArray();
                                        
                                        if ($question->type === 'single_choice') {
                                            if (isset($selectedOptionIds[0]) && in_array($selectedOptionIds[0], $correctOptionIds, true)) {
                                                $pointsEarned = $points;
                                                $isCorrect = true;
                                            }
                                        } else {
                                            // Multiple choice
                                            $scoringMode = $question->multiple_choice_scoring ?? 'per_option';
                                            if ($scoringMode === 'all_or_nothing') {
                                                sort($selectedOptionIds);
                                                sort($correctOptionIds);
                                                if ($selectedOptionIds === $correctOptionIds) {
                                                    $pointsEarned = $points;
                                                    $isCorrect = true;
                                                }
                                            } else {
                                                $correctCount = count(array_intersect($selectedOptionIds, $correctOptionIds));
                                                $incorrectCount = count(array_diff($selectedOptionIds, $correctOptionIds));
                                                $totalOptions = count($correctOptionIds);
                                                
                                                if ($totalOptions > 0 && $incorrectCount === 0) {
                                                    $pointsEarned = ($correctCount / $totalOptions) * $points;
                                                    if (abs($pointsEarned - $points) < 0.001) {
                                                        $isCorrect = true;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                } elseif ($question->type === 'free_text') {
                                    $textResponse = $userResponse['text_response'] ?? '';
                                    $pointsEarned = (float)($userResponse['manual_score'] ?? 0.0);
                                    if (abs($pointsEarned - $points) < 0.001) {
                                        $isCorrect = true;
                                    }
                                }
                                
                                $questionsReview[] = [
                                    'id' => $question->id,
                                    'type' => $question->type,
                                    'text' => $question->text,
                                    'points' => $points,
                                    'points_earned' => round($pointsEarned, 2),
                                    'is_correct' => $isCorrect,
                                    'options' => $question->options->map(function ($opt) {
                                        return [
                                            'id' => $opt->id,
                                            'text' => $opt->text,
                                            'is_correct' => (bool)$opt->is_correct,
                                        ];
                                    })->values()->toArray(),
                                    'selected_options' => $selectedOptionIds,
                                    'text_response' => $textResponse,
                                    'reference_answer' => $question->reference_answer ?? '',
                                ];
                            }
                        }
                        
                        return [
                            'id' => $attempt->id,
                            'questionnaire_title' => $q?->title ?? 'Unknown',
                            'score' => $showScore ? round($attempt->total_score ?? $attempt->auto_score, 2) : null,
                            'passed' => $showScore ? $attempt->passed : null,
                            'completed_at' => $attempt->completed_at,
                            'results_published' => (bool)$showScore,
                            'questions_review' => $questionsReview,
                        ];
                    });
                
                return Inertia::render('Student/Results', [
                    'user' => $userData,
                    'attempts' => $completedAttempts
                ]);
            })->name('results');
        });

        // Examiner Routes
        Route::prefix('examiner')->name('examiner.')->middleware(['role:examiner'])->group(function () {
            Route::get('/dashboard', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'examiner',
                    'is_active' => $user->is_active,
                ];
                
                $questionnairesQuery = \App\Models\Questionnaire::query();
                $pendingGradingQuery = \App\Models\Attempt::where('status', 'completed')->whereNull('total_score');
                $recentActivitiesQuery = \App\Models\Attempt::with('user', 'questionnaire')->latest()->take(10);
                
                if ($user->isAdministrator()) {
                    if ($user->organization_id) {
                        $questionnairesQuery->where('organization_id', $user->organization_id);
                        $pendingGradingQuery->whereHas('questionnaire', function($q) use ($user) {
                            $q->where('organization_id', $user->organization_id);
                        });
                        $recentActivitiesQuery->whereHas('questionnaire', function($q) use ($user) {
                            $q->where('organization_id', $user->organization_id);
                        });
                    }
                } else {
                    $questionnairesQuery->where('created_by', $user->id);
                    $pendingGradingQuery->whereHas('questionnaire', function($q) use ($user) {
                        $q->where('created_by', $user->id);
                    });
                    $recentActivitiesQuery->whereHas('questionnaire', function($q) use ($user) {
                        $q->where('created_by', $user->id);
                    });
                }
                
                $stats = [
                    'total_questionnaires' => $questionnairesQuery->count(),
                    'total_questions' => $user->isAdministrator() 
                        ? \App\Models\Question::count() 
                        : \App\Models\Question::where('created_by', $user->id)->count(),
                    'pending_grading' => $pendingGradingQuery->count(),
                    'active_students' => \App\Models\User::whereHas('role', function($q) {
                        $q->where('slug', 'student');
                    })->where('is_active', true)->count(),
                ];
                
                $recentActivities = $recentActivitiesQuery->get()->map(function($a) {
                    $qTitle = $a->questionnaire?->title ?? 'Unknown';
                    return [
                        'id' => $a->id,
                        'description' => "{$a->user->first_name} {$a->user->last_name} submitted '{$qTitle}'",
                        'type' => 'submission',
                        'created_at' => $a->completed_at ?? $a->updated_at,
                    ];
                });
                
                return Inertia::render('Examiner/Dashboard', [
                    'user' => $userData,
                    'stats' => $stats,
                    'recentActivities' => $recentActivities,
                ]);
            })->name('dashboard');

            Route::get('/questionnaires', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'examiner',
                ];
                
                $questionnairesQuery = \App\Models\Questionnaire::withCount('questions');
                
                if ($user->isAdministrator()) {
                    if ($user->organization_id) {
                        $questionnairesQuery->where('organization_id', $user->organization_id);
                    }
                } else {
                    $questionnairesQuery->where('created_by', $user->id);
                }
                
                $questionnaires = $questionnairesQuery->get();
                
                return Inertia::render('Examiner/Questionnaires', [
                    'user' => $userData,
                    'questionnaires' => $questionnaires
                ]);
            })->name('questionnaires');

            Route::get('/questions', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'examiner',
                ];
                
                // Get filtered questions with options and questionnaires
                $questionsQuery = \App\Models\Question::with(['questionnaires', 'options']);
                
                if ($user->isAdministrator()) {
                    if ($user->organization_id) {
                        $questionsQuery->where(function ($query) use ($user) {
                            $query->where('created_by', $user->id)
                                  ->orWhereHas('questionnaires', function ($q) use ($user) {
                                      $q->where('organization_id', $user->organization_id);
                                  });
                        });
                    }
                } else {
                    $questionsQuery->where('created_by', $user->id);
                }
                
                $questions = $questionsQuery->orderBy('id', 'desc')->get()->map(function ($question) {
                    return [
                        'id' => $question->id,
                        'text' => $question->text,
                        'type' => $question->type,
                        'points' => (float)$question->points,
                        'is_active' => $question->is_active,
                        'reference_answer' => $question->reference_answer,
                        'min_words' => $question->min_words,
                        'max_words' => $question->max_words,
                        'questionnaires' => $question->questionnaires->map(function ($q) {
                            return [
                                'id' => $q->id,
                                'title' => $q->title,
                            ];
                        })->values()->toArray(),
                        'options' => $question->options->map(function ($opt) {
                            return [
                                'id' => $opt->id,
                                'text' => $opt->text,
                                'is_correct' => (bool)$opt->is_correct,
                            ];
                        })->values()->toArray(),
                    ];
                });
                
                // Get questionnaires list for dropdown filtering
                $questionnairesQuery = \App\Models\Questionnaire::query();
                if ($user->isAdministrator()) {
                    if ($user->organization_id) {
                        $questionnairesQuery->where('organization_id', $user->organization_id);
                    }
                } else {
                    $questionnairesQuery->where('created_by', $user->id);
                }
                $questionnairesList = $questionnairesQuery->orderBy('title')->get(['id', 'title']);
                
                return Inertia::render('Examiner/Questions', [
                    'user' => $userData,
                    'questions' => $questions,
                    'questionnaires' => $questionnairesList,
                    'success' => session('success'),
                ]);
            })->name('questions');

            Route::get('/questionnaires/create', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'examiner',
                ];

                return Inertia::render('Examiner/CreateQuestionnaire', [
                    'user' => $userData,
                ]);
            })->name('questionnaires.create');

            // View a single questionnaire (examiner) - prevents 404 when clicking "View"
            Route::get('/questionnaires/{id}', function ($id) {
                $user = auth()->user();
                $questionnaire = \App\Models\Questionnaire::with('questions.options')->findOrFail($id);

                // Only the creator or administrators can view this page
                $canAccess = (int)$questionnaire->created_by === (int)$user->id 
                    || $user->isAdministrator();

                if (!$canAccess) {
                    abort(404);
                }

                return Inertia::render('Examiner/ViewQuestionnaire', [
                    'user' => [
                        'id' => $user->id,
                        'first_name' => $user->first_name,
                        'last_name' => $user->last_name,
                        'email' => $user->email,
                        'role' => $user->role->slug ?? 'examiner',
                    ],
                    'questionnaire' => $questionnaire,
                ]);
            })->name('questionnaires.show');

            Route::get('/questionnaires/{id}/edit', function ($id) {
                $user = auth()->user();
                $questionnaire = \App\Models\Questionnaire::with('questions.options')->findOrFail($id);
                $canAccess = (int)$questionnaire->created_by === (int)$user->id 
                    || $user->isAdministrator();

                if (!$canAccess) {
                    abort(404);
                }

                return Inertia::render('Examiner/EditQuestionnaire', [
                    'user' => [
                        'id' => $user->id,
                        'username' => $user->username,
                        'first_name' => $user->first_name,
                        'last_name' => $user->last_name,
                        'email' => $user->email,
                        'role' => $user->role->slug ?? 'examiner',
                    ],
                    'questionnaire' => $questionnaire,
                ]);
            })->name('questionnaires.edit');

            Route::put('/questionnaires/{id}', function (Request $request, $id) {
                $user = auth()->user();
                $questionnaire = \App\Models\Questionnaire::findOrFail($id);
                $canAccess = (int)$questionnaire->created_by === (int)$user->id 
                    || $user->isAdministrator();

                if (!$canAccess) {
                    abort(404);
                }

                $request->validate([
                    'title' => 'required|string|max:255',
                    'description' => 'nullable|string',
                    'instructions' => 'nullable|string',
                    'time_limit_minutes' => 'required|integer|min:1',
                    'available_from' => 'nullable|date',
                    'available_until' => 'nullable|date|after_or_equal:available_from',
                    'status' => 'required|in:draft,published',
                    'passing_score' => 'nullable|numeric|min:0',
                    'allowed_attempts' => 'nullable|integer|min:1',
                ]);

                $questionnaire->update([
                    'title' => $request->title,
                    'description' => $request->description,
                    'instructions' => $request->instructions,
                    'status' => $request->status,
                    'time_limit_minutes' => $request->time_limit_minutes,
                    'available_from' => $request->available_from,
                    'available_until' => $request->available_until,
                    'passing_score' => $request->passing_score,
                    'allowed_attempts' => $request->allowed_attempts ?? 1,
                ]);

                // Sync assignments' due_date with the new available_until
                $questionnaire->assignments()->update([
                    'due_date' => $request->available_until ? \Carbon\Carbon::parse($request->available_until) : null
                ]);

                return redirect()->route('examiner.questionnaires')->with('success', 'Questionnaire updated successfully.');
            })->name('questionnaires.update');

            Route::delete('/questionnaires/{id}', function ($id) {
                $user = auth()->user();
                $questionnaire = \App\Models\Questionnaire::findOrFail($id);

                $canDelete = (int)$questionnaire->created_by === (int)$user->id 
                    || $user->isAdministrator();

                if (!$canDelete) {
                    abort(404);
                }

                // Delete associated assignments and attempts to clean up correctly
                $questionnaire->assignments()->delete();
                $questionnaire->attempts()->delete();
                $questionnaire->delete();

                return redirect()->route('examiner.questionnaires')->with('success', 'Questionnaire deleted successfully.');
            })->name('questionnaires.destroy');

            Route::post('/questionnaires', function (Request $request) {
                $user = auth()->user();
                $request->validate([
                    'title' => 'required|string|max:255',
                    'description' => 'nullable|string',
                    'instructions' => 'nullable|string',
                    'time_limit_minutes' => 'required|integer|min:1',
                    'available_from' => 'nullable|date',
                    'available_until' => 'nullable|date|after_or_equal:available_from',
                    'status' => 'required|in:draft,published',
                    'passing_score' => 'nullable|numeric|min:0',
                    'allowed_attempts' => 'nullable|integer|min:1',
                    'is_imported' => 'nullable|boolean',
                    'questions' => 'nullable|array',
                    'questions.*.type' => 'required_with:questions|in:single_choice,multiple_choice,free_text',
                    'questions.*.text' => 'required_with:questions|string',
                    'questions.*.points' => 'nullable|numeric|min:0',
                    'questions.*.options' => 'nullable|array',
                    'questions.*.options.*.text' => 'nullable|string',
                    'questions.*.options.*.is_correct' => 'nullable|boolean',
                    'questions.*.reference_answer' => 'nullable|string',
                ]);

                $questionnaire = \App\Models\Questionnaire::create([
                    'title' => $request->title,
                    'description' => $request->description,
                    'instructions' => $request->instructions,
                    'status' => $request->status,
                    'time_limit_minutes' => $request->time_limit_minutes,
                    'available_from' => $request->available_from,
                    'available_until' => $request->available_until,
                    'passing_score' => $request->passing_score,
                    'allowed_attempts' => $request->allowed_attempts ?? 1,
                    'created_by' => $user->id,
                    'organization_id' => $user->organization_id,
                    'is_imported' => $request->boolean('is_imported', false),
                ]);

                if ($request->filled('questions')) {
                    foreach ($request->questions as $index => $questionData) {
                        $question = \App\Models\Question::create([
                            'created_by' => $user->id,
                            'type' => $questionData['type'] ?? 'single_choice',
                            'text' => $questionData['text'] ?? 'Untitled question',
                            'points' => $questionData['points'] ?? 1,
                            'reference_answer' => $questionData['reference_answer'] ?? null,
                            'explanation' => $questionData['explanation'] ?? null,
                        ]);

                        if (in_array($questionData['type'] ?? '', ['single_choice', 'multiple_choice'], true) && !empty($questionData['options'])) {
                            foreach ($questionData['options'] as $optionIndex => $optionData) {
                                DB::table('question_options')->insert([
                                    'question_id' => $question->id,
                                    'text' => $optionData['text'] ?? '',
                                    'is_correct' => !empty($optionData['is_correct']),
                                    'order' => $optionIndex + 1,
                                    'score_percentage' => 100,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                            }
                        }

                        $questionnaire->questions()->attach($question->id, ['order' => $index + 1]);
                    }
                }

                return redirect()->route('examiner.questionnaires')->with('success', 'Questionnaire created successfully.');
            })->name('questionnaires.store');

            Route::get('/questions/import', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'examiner',
                ];

                return Inertia::render('Examiner/ImportQuestions', [
                    'user' => $userData,
                ]);
            })->name('questions.import');

            Route::post('/questions/import', function (Request $request) {
                $user = auth()->user();
                $request->validate([
                    'question_file' => 'required_without:question_file_url|file|mimes:csv,txt,json,docx,xlsx,xls,zip',
                    'question_file_url' => 'required_without:question_file|nullable|url',
                ]);

                $questions = [];
                $content = '';
                $extension = null;
                $tempFilePath = null;

                $allowedQuestionTypes = ['single_choice', 'multiple_choice', 'free_text'];

                $normalizeType = function ($type) use ($allowedQuestionTypes) {
                    if (! is_string($type) || trim($type) === '') {
                        return null;
                    }

                    $value = strtolower(trim($type));
                    $value = preg_replace('/[\s\-]+/', '_', $value);
                    $value = trim($value, '_');

                    $aliases = [
                        'singlechoice' => 'single_choice',
                        'single_choice' => 'single_choice',
                        'single-choice' => 'single_choice',
                        'single choice' => 'single_choice',
                        'multiplechoice' => 'multiple_choice',
                        'multiple_choice' => 'multiple_choice',
                        'multiple-choice' => 'multiple_choice',
                        'multiple choice' => 'multiple_choice',
                        'freetext' => 'free_text',
                        'free_text' => 'free_text',
                        'free-text' => 'free_text',
                        'free text' => 'free_text',
                    ];

                    if (isset($aliases[$value])) {
                        return $aliases[$value];
                    }

                    return in_array($value, $allowedQuestionTypes, true) ? $value : null;
                };

                $normalizeNumber = function ($value, $default = null, $integer = false) {
                    if (is_numeric($value)) {
                        return $integer ? (int) $value : (float) $value;
                    }

                    if (is_string($value)) {
                        $value = trim($value);
                        if ($integer && preg_match('/^-?\d+$/', $value)) {
                            return (int) $value;
                        }
                        if (preg_match('/^-?\d+(?:\.\d+)?$/', $value)) {
                            return $integer ? (int) $value : (float) $value;
                        }
                    }

                    return $default;
                };

                $normalizeOptions = function ($options) {
                    if (is_array($options)) {
                        return array_values(array_filter(array_map(function ($option) {
                            if (is_string($option)) {
                                $o = preg_replace('/^\s*\d+\.\s*/', '', $option);
                                $o = preg_replace('/^[A-Z]\)\s*/', '', $o);
                                $o = preg_replace('/^[A-Z]\.\s*/', '', $o);
                                return trim($o);
                            }
                            if (is_array($option) && isset($option['text'])) {
                                $text = preg_replace('/^\s*\d+\.\s*/', '', $option['text']);
                                $text = preg_replace('/^[A-Z]\)\s*/', '', $text);
                                $text = preg_replace('/^[A-Z]\.\s*/', '', $text);
                                return ['text' => trim($text), 'is_correct' => ! empty($option['is_correct'])];
                            }
                            return null;
                        }, $options), fn ($value) => $value !== null));
                    }

                    if (is_string($options)) {
                        $options = trim($options);
                        if ($options === '') {
                            return [];
                        }

                        if (str_contains($options, '|')) {
                            $parts = explode('|', $options);
                        } elseif (preg_match('/[\r\n]/', $options)) {
                            $parts = preg_split('/[\r\n]+/', $options);
                        } elseif (str_contains($options, ';')) {
                            $parts = explode(';', $options);
                        } elseif (str_contains($options, ',')) {
                            $parts = explode(',', $options);
                        } else {
                            $parts = [$options];
                        }

                        return array_values(array_filter(array_map(function($o) {
                            $o = preg_replace('/^\s*\d+\.\s*/', '', $o);
                            $o = preg_replace('/^[A-Z]\)\s*/', '', $o);
                            $o = preg_replace('/^[A-Z]\.\s*/', '', $o);
                            return trim($o);
                        }, $parts), fn ($value) => $value !== null));
                    }

                    return [];
                };

                $normalizeCorrectOptions = function ($correctOptions) {
                    if (is_array($correctOptions)) {
                        return array_values(array_filter(array_map('trim', $correctOptions), fn ($value) => $value !== ''));
                    }

                    if (is_string($correctOptions)) {
                        $correctOptions = trim($correctOptions);
                        if ($correctOptions === '') {
                            return [];
                        }

                        return array_values(array_filter(array_map('trim', preg_split('/[,|;]+/', $correctOptions)), fn ($value) => $value !== ''));
                    }

                    return [];
                };

                $extractOptionColumns = function ($item) {
                    $options = [];
                    $optionKeys = [];
                    foreach ($item as $key => $value) {
                        $cleanKey = trim(strtolower((string) $key));
                        if (in_array($cleanKey, ['options', 'choices', 'selects', 'option', 'choice', 'select'], true)) {
                            continue;
                        }
                        if (preg_match('/^(option|choice|select)[\s_-]?([a-z0-9]+)$/i', $cleanKey, $matches)) {
                            $suffix = $matches[2];
                            $optionKeys[] = [
                                'key' => $key,
                                'value' => $value,
                                'suffix' => $suffix
                            ];
                        }
                    }

                    if (!empty($optionKeys)) {
                        usort($optionKeys, function ($a, $b) {
                            $sa = $a['suffix'];
                            $sb = $b['suffix'];
                            if (is_numeric($sa) && is_numeric($sb)) {
                                return (int)$sa - (int)$sb;
                            }
                            return strcmp($sa, $sb);
                        });

                        foreach ($optionKeys as $opt) {
                            $val = trim((string)$opt['value']);
                            $options[] = $val;
                        }
                    }
                    return $options;
                };

                $normalizeImportedQuestion = function ($item) use ($normalizeType, $normalizeNumber, $normalizeOptions, $normalizeCorrectOptions, $extractOptionColumns) {
                    $type = $normalizeType($item['type'] ?? $item['question_type'] ?? '') ?? 'single_choice';
                    
                    $text = '';
                    foreach ($item as $key => $value) {
                        $cleanKey = trim(strtolower((string) $key));
                        if (in_array($cleanKey, ['text', 'question_text', 'question', 'quetion', 'quetion_text', 'questiontext', 'quetiontext'], true)) {
                            $text = trim((string) $value);
                            if ($text !== '') {
                                break;
                            }
                        }
                    }
                    if ($text === '') {
                        $text = trim((string) ($item['text'] ?? $item['question_text'] ?? $item['question'] ?? $item['quetion'] ?? ''));
                    }

                    $optionsList = $extractOptionColumns($item);
                    if (empty($optionsList)) {
                        $optionsRaw = $item['options'] ?? $item['option'] ?? $item['choices'] ?? '';
                        $optionsList = $normalizeOptions($optionsRaw);
                    }

                    $correctOptionsRaw = $item['correct_options'] ?? $item['correct_option'] ?? $item['answer'] ?? $item['correct_answer'] ?? '';
                    $correctOptionsList = $normalizeCorrectOptions($correctOptionsRaw);

                    $referenceAnswer = trim((string) ($item['reference_answer'] ?? ''));
                    if ($type === 'free_text' && empty($referenceAnswer) && !empty($correctOptionsRaw)) {
                        $referenceAnswer = trim((string) $correctOptionsRaw);
                    }

                    return [
                        'type' => $type,
                        'text' => $text !== '' ? $text : 'Imported question',
                        'explanation' => trim((string) ($item['explanation'] ?? '')) ?: null,
                        'points' => $normalizeNumber($item['points'] ?? $item['point'] ?? null, 1),
                        'multiple_choice_scoring' => trim((string) ($item['multiple_choice_scoring'] ?? '')) ?: null,
                        'correct_option_points' => $normalizeNumber($item['correct_option_points'] ?? null, null),
                        'incorrect_option_penalty' => $normalizeNumber($item['incorrect_option_penalty'] ?? null, null),
                        'reference_answer' => $referenceAnswer ?: null,
                        'grading_rubric' => trim((string) ($item['grading_rubric'] ?? '')) ?: null,
                        'max_words' => $normalizeNumber($item['max_words'] ?? null, null, true),
                        'min_words' => $normalizeNumber($item['min_words'] ?? null, null, true),
                        'metadata' => $item['metadata'] ?? null,
                        'options' => $optionsList,
                        'correct_options' => $correctOptionsList,
                    ];
                };

                $parseXlsx = function ($filePath) {
                    $zip = new \ZipArchive();
                    if ($zip->open($filePath) !== true) {
                        return [];
                    }

                    $sharedStrings = [];
                    $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
                    if ($sharedStringsXml !== false) {
                        $xml = @simplexml_load_string($sharedStringsXml);
                        if ($xml) {
                            foreach ($xml->si as $si) {
                                if (isset($si->t)) {
                                    $sharedStrings[] = (string)$si->t;
                                } else {
                                    $text = '';
                                    if (isset($si->r)) {
                                        foreach ($si->r as $r) {
                                            $text .= (string)$r->t;
                                        }
                                    }
                                    $sharedStrings[] = $text;
                                }
                            }
                        }
                    }

                    $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
                    if ($sheetXml === false) {
                        $zip->close();
                        return [];
                    }

                    $xml = @simplexml_load_string($sheetXml);
                    $zip->close();
                    if (!$xml) {
                        return [];
                    }

                    $rows = [];
                    $colLetterToIndex = function ($col) {
                        $len = strlen($col);
                        $idx = 0;
                        for ($i = 0; $i < $len; $i++) {
                            $idx = $idx * 26 + (ord($col[$i]) - 64);
                        }
                        return $idx - 1;
                    };

                    foreach ($xml->sheetData->row as $rowXml) {
                        $rowIdx = (int)$rowXml['r'] - 1;
                        $rowData = [];
                        $maxColIdx = -1;
                        foreach ($rowXml->c as $cellXml) {
                            $rAttr = (string)$cellXml['r'];
                            if (preg_match('/^([A-Z]+)([0-9]+)$/', $rAttr, $matches)) {
                                $colLetter = $matches[1];
                                $colIdx = $colLetterToIndex($colLetter);
                                $maxColIdx = max($maxColIdx, $colIdx);

                                $val = (string)$cellXml->v;
                                $t = (string)$cellXml['t'];
                                if ($t === 's') {
                                    $rowData[$colIdx] = $sharedStrings[(int)$val] ?? '';
                                } else {
                                    $rowData[$colIdx] = $val;
                                }
                            }
                        }

                        for ($i = 0; $i <= $maxColIdx; $i++) {
                            if (!isset($rowData[$i])) {
                                $rowData[$i] = '';
                            }
                        }
                        ksort($rowData);
                        $rows[$rowIdx] = $rowData;
                    }

                    ksort($rows);
                    return array_values($rows);
                };

                if ($request->hasFile('question_file')) {
                    $file = $request->file('question_file');
                    $clientExtension = strtolower($file->getClientOriginalExtension());
                    $extension = in_array($clientExtension, ['csv', 'txt', 'json', 'docx', 'xlsx', 'xls'], true) 
                        ? $clientExtension 
                        : strtolower($file->extension());
                    $content = file_get_contents($file->getRealPath());
                    $filePath = $file->getRealPath();
                } else {
                    $url = $request->input('question_file_url');
                    $response = \Illuminate\Support\Facades\Http::timeout(20)->get($url);
                    if (! $response->successful()) {
                        return redirect()->route('examiner.questions.import')
                            ->withErrors(['question_file_url' => 'Unable to fetch the cloud file. Ensure the file URL is publicly accessible.']);
                    }
                    $content = $response->body();
                    $extension = strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));

                    if (! $extension) {
                        $contentType = strtolower($response->header('Content-Type', ''));
                        if (str_contains($contentType, 'json')) {
                            $extension = 'json';
                        } elseif (str_contains($contentType, 'officedocument.wordprocessingml.document') || str_contains($contentType, 'zip')) {
                            $extension = 'docx';
                        } elseif (str_contains($contentType, 'officedocument.spreadsheetml.sheet')) {
                            $extension = 'xlsx';
                        } elseif (str_contains($contentType, 'csv') || str_contains($contentType, 'text/plain')) {
                            $extension = 'csv';
                        }
                    }

                    if ($extension === 'docx' || $extension === 'xlsx') {
                        $tempFilePath = tempnam(sys_get_temp_dir(), $extension);
                        file_put_contents($tempFilePath, $content);
                        $filePath = $tempFilePath;
                    }
                }

                if (! in_array($extension, ['csv', 'txt', 'json', 'docx', 'xlsx', 'xls'], true)) {
                    if ($tempFilePath) {
                        @unlink($tempFilePath);
                    }
                    return redirect()->route('examiner.questions.import')
                        ->withErrors(['question_file_url' => 'Unsupported file format. Only CSV, JSON, DOCX, and XLSX are supported.']);
                }

                if ($extension === 'xls') {
                    if ($tempFilePath) {
                        @unlink($tempFilePath);
                    }
                    return redirect()->route('examiner.questions.import')
                        ->withErrors([$request->hasFile('question_file') ? 'question_file' : 'question_file_url' => 'Legacy Excel format (.xls) is not supported. Please save your file as .xlsx and upload it again.']);
                }

                if ($extension === 'docx') {
                    $zip = new \ZipArchive();
                    if ($zip->open($filePath) === true) {
                        $xml = $zip->getFromName('word/document.xml');
                        $zip->close();
                        if ($xml !== false) {
                            $xml = preg_replace('/<\/w:p[^>]*>/', "\n", $xml);
                            $xml = preg_replace('/<\/w:r[^>]*>/', '', $xml);
                            $xml = str_replace(['<w:tab/>', '<w:tab />', '<w:tab>', '</w:tab>'], "\t", $xml);
                            $content = strip_tags($xml);
                            $content = trim(preg_replace('/\r\n|\r|\n+/', "\n", $content));
                        }
                    }
                }

                if ($extension === 'json') {
                    $questions = json_decode($content, true) ?: [];
                } elseif ($extension === 'xlsx') {
                    $rows = $parseXlsx($filePath);
                    if (!empty($rows)) {
                        $headers = array_shift($rows);
                        if (is_array($headers)) {
                            $headers = array_map(function ($header) {
                                if (str_starts_with($header, "\xEF\xBB\xBF")) {
                                    $header = substr($header, 3);
                                }
                                if (str_starts_with($header, "\xFF\xFE")) {
                                    $header = substr($header, 2);
                                }
                                if (str_starts_with($header, "\xFE\xFF")) {
                                    $header = substr($header, 2);
                                }
                                return trim(strtolower((string) $header));
                            }, $headers);
                        }

                        foreach ($rows as $row) {
                            if (empty($row) || (count($row) === 1 && $row[0] === '')) {
                                continue;
                            }
                            if (count($row) !== count($headers)) {
                                if (count($row) < count($headers)) {
                                    $row = array_pad($row, count($headers), '');
                                } else {
                                    $row = array_slice($row, 0, count($headers));
                                }
                            }
                            $questions[] = array_combine($headers, $row);
                        }
                    }
                } elseif ($extension === 'docx') {
                    $lines = preg_split('/\r\n|\r|\n/', trim($content));
                    $current = [];
                    $blocks = [];

                    foreach ($lines as $line) {
                        $line = trim($line);
                        if ($line === '') {
                            if (! empty($current)) {
                                $blocks[] = $current;
                                $current = [];
                            }
                            continue;
                        }
                        $current[] = $line;
                    }

                    if (! empty($current)) {
                        $blocks[] = $current;
                    }

                    foreach ($blocks as $block) {
                        if (count($block) < 1) {
                            continue;
                        }

                        $firstLineType = $normalizeType($block[0]);
                        if ($firstLineType !== null && count($block) > 1) {
                            $type = $firstLineType;
                            $text = trim($block[1]);
                            $remaining = array_slice($block, 2);
                        } else {
                            $type = 'single_choice';
                            if (count($block) > 1 && ! str_ends_with(trim($block[0]), '?') && str_contains($block[1], '?')) {
                                $text = trim($block[1]);
                                $remaining = array_slice($block, 2);
                            } else {
                                $text = trim($block[0]);
                                $remaining = array_slice($block, 1);
                            }
                        }

                        $options = [];
                        $correctOptions = '';
                        $points = 1;

                        if (count($remaining) === 1 && str_contains($remaining[0], '|')) {
                            $options = array_map('trim', explode('|', $remaining[0]));
                        } else {
                            foreach ($remaining as $line) {
                                $line = trim(preg_replace('/^[A-Z]\.\s*/', '', $line));
                                if ($line === '') {
                                    continue;
                                }

                                if (preg_match('/^(answer|correct|correct option|key)[:\s]/i', $line)) {
                                    $correctOptions = trim(preg_replace('/^(answer|correct|correct option|key)[:\s]*/i', '', $line));
                                    continue;
                                }

                                if (preg_match('/^(points|score)[:\s]*([0-9]+(?:\.[0-9]+)?)/i', $line, $matches)) {
                                    $points = (float) $matches[2];
                                    continue;
                                }

                                $options[] = $line;
                            }
                        }

                        $questions[] = [
                            'type' => $type,
                            'text' => $text,
                            'options' => $options,
                            'correct_options' => $correctOptions,
                            'points' => $points,
                        ];
                    }
                } elseif (in_array($extension, ['csv', 'txt'], true)) {
                    $rows = array_map('str_getcsv', preg_split('/\r\n|\r|\n/', trim($content)));
                    $headers = array_shift($rows);
                    if (is_array($headers)) {
                        $headers = array_map(function ($header) {
                            if (str_starts_with($header, "\xEF\xBB\xBF")) {
                                $header = substr($header, 3);
                            }
                            if (str_starts_with($header, "\xFF\xFE")) {
                                $header = substr($header, 2);
                            }
                            if (str_starts_with($header, "\xFE\xFF")) {
                                $header = substr($header, 2);
                            }
                            return trim(strtolower((string) $header));
                        }, $headers);
                    }

                    foreach ($rows as $row) {
                        if (empty($row) || (count($row) === 1 && $row[0] === null)) {
                            continue;
                        }
                        if (count($row) !== count($headers)) {
                            if (count($row) < count($headers)) {
                                $row = array_pad($row, count($headers), '');
                            } else {
                                $row = array_slice($row, 0, count($headers));
                            }
                        }
                        $questions[] = array_combine($headers, $row);
                    }
                }

                $questions = array_map($normalizeImportedQuestion, $questions);

                foreach ($questions as $i => $q) {
                    $questions[$i]['import_order'] = $i + 1;
                }

                if ($tempFilePath) {
                    @unlink($tempFilePath);
                }

                if (empty($questions)) {
                    return redirect()->route('examiner.questions.import')
                        ->withErrors([$request->hasFile('question_file') ? 'question_file' : 'question_file_url' => 'No questions were detected in the provided file. Please verify the format and try again.']);
                }



                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'examiner',
                ];

                return Inertia::render('Examiner/CreateQuestionnaire', [
                    'user' => $userData,
                    'importedQuestions' => $questions,
                ]);
            })->name('questions.import.store');

            Route::post('/grading/{attempt}/score', function (Request $request, \App\Models\Attempt $attempt) {
                $user = auth()->user();
                if (!$user->isAdministrator() && (int)$attempt->questionnaire?->created_by !== (int)$user->id) {
                    abort(404);
                }

                $request->validate([
                    'manual_score' => 'nullable|numeric|min:0',
                    'question_scores' => 'nullable|array',
                    'question_scores.*' => 'required|numeric|min:0',
                    'results_published' => 'boolean',
                ]);

                if ($request->has('question_scores')) {
                    $manualScorePoints = (float)array_sum($request->question_scores);
                } else {
                    $manualScorePoints = (float)($request->manual_score ?? 0);
                }
                
                $maxPossible = (float)$attempt->max_possible_score;
                $autoScorePercentage = (float)$attempt->auto_score;
                
                $rawAutoPoints = ($autoScorePercentage / 100) * $maxPossible;
                
                $totalPoints = $rawAutoPoints + $manualScorePoints;
                
                $finalPercentage = $maxPossible > 0 ? ($totalPoints / $maxPossible) * 100 : 0;
                $finalPercentage = round(max(0, min(100, $finalPercentage)), 2);
                
                $passed = $finalPercentage >= ($attempt->questionnaire?->passing_score ?? 50);

                // Update progress_data to save the manual scores awarded
                $progressData = json_decode($attempt->progress_data, true) ?? [];
                if ($request->has('question_scores') && isset($progressData['responses'])) {
                    foreach ($request->question_scores as $qId => $score) {
                        if (isset($progressData['responses'][$qId])) {
                            $progressData['responses'][$qId]['manual_score'] = $score;
                            $progressData['responses'][$qId]['is_graded'] = true;
                        }
                    }
                }

                $attempt->update([
                    'manual_score' => $manualScorePoints,
                    'total_score' => $finalPercentage,
                    'passed' => $passed,
                    'results_published' => true,
                    'progress_data' => json_encode($progressData),
                ]);

                return redirect()->route('examiner.grading')->with('success', 'Submission graded successfully.');
            })->name('grading.score');

            Route::get('/grading', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'examiner',
                ];
                
                $pendingGradingQuery = \App\Models\Attempt::where('status', 'completed')
                    ->whereNull('total_score')
                    ->with('user', 'questionnaire.questions');

                if ($user->isAdministrator()) {
                    if ($user->organization_id) {
                        $pendingGradingQuery->whereHas('questionnaire', function($q) use ($user) {
                            $q->where('organization_id', $user->organization_id);
                        });
                    }
                } else {
                    $pendingGradingQuery->whereHas('questionnaire', function($q) use ($user) {
                        $q->where('created_by', $user->id);
                    });
                }

                $pendingGrading = $pendingGradingQuery->get()
                    ->map(function ($attempt) {
                        $progress = json_decode($attempt->progress_data, true) ?? [];
                        $responses = $progress['responses'] ?? [];
                        
                        $freeTextQuestions = $attempt->questionnaire
                            ? $attempt->questionnaire->questions
                                ->where('type', 'free_text')
                                ->map(function ($q) use ($responses) {
                                    $response = $responses[$q->id] ?? null;
                                    return [
                                        'id' => $q->id,
                                        'text' => $q->text,
                                        'points' => (float)($q->pivot->points_override ?? $q->points),
                                        'student_response' => $response['text_response'] ?? 'No answer provided.',
                                    ];
                                })->values()
                            : collect([]);

                        return [
                            'id' => $attempt->id,
                            'attempt_number' => $attempt->attempt_number,
                            'completed_at' => $attempt->completed_at,
                            'auto_score' => $attempt->auto_score,
                            'max_possible_score' => $attempt->max_possible_score,
                            'user' => [
                                'first_name' => $attempt->user->first_name,
                                'last_name' => $attempt->user->last_name,
                                'email' => $attempt->user->email,
                            ],
                            'questionnaire' => [
                                'id' => $attempt->questionnaire?->id,
                                'title' => $attempt->questionnaire?->title ?? 'Unknown',
                            ],
                            'free_text_questions' => $freeTextQuestions,
                        ];
                    });
                
                return Inertia::render('Examiner/Grading', [
                    'user' => $userData,
                    'pendingGrading' => $pendingGrading
                ]);
            })->name('grading');

            Route::get('/reports', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'examiner',
                ];
                
                $reportsQuery = \App\Models\Attempt::where('status', 'completed')
                    ->with('user', 'questionnaire');

                if ($user->isAdministrator()) {
                    if ($user->organization_id) {
                        $reportsQuery->whereHas('questionnaire', function($q) use ($user) {
                            $q->where('organization_id', $user->organization_id);
                        });
                    }
                } else {
                    $reportsQuery->whereHas('questionnaire', function($q) use ($user) {
                        $q->where('created_by', $user->id);
                    });
                }

                $reports = $reportsQuery->get()
                    ->groupBy('questionnaire_id');
                
                return Inertia::render('Examiner/Reports', [
                    'user' => $userData,
                    'reports' => $reports
                ]);
            })->name('reports');
        });

        // Administrator Routes
        Route::prefix('admin')->name('admin.')->middleware(['role:administrator'])->group(function () {
            Route::get('/dashboard', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'administrator',
                    'is_active' => $user->is_active,
                ];
                
                $stats = [
                    'total_users' => \App\Models\User::count(),
                    'active_students' => \App\Models\User::whereHas('role', function($q) {
                        $q->where('slug', 'student');
                    })->where('is_active', true)->count(),
                    'active_examiners' => \App\Models\User::whereHas('role', function($q) {
                        $q->where('slug', 'examiner');
                    })->where('is_active', true)->count(),
                    'total_questionnaires' => \App\Models\Questionnaire::count(),
                ];
                
                $recentUsers = \App\Models\User::with('role')
                    ->latest()
                    ->take(5)
                    ->get()
                    ->map(function($u) {
                        return [
                            'id' => $u->id,
                            'first_name' => $u->first_name,
                            'last_name' => $u->last_name,
                            'email' => $u->email,
                            'role' => $u->role->slug ?? 'student',
                            'is_active' => $u->is_active,
                            'created_at' => $u->created_at,
                        ];
                    });
                
                return Inertia::render('Admin/Dashboard', [
                    'user' => $userData,
                    'stats' => $stats,
                    'recentUsers' => $recentUsers,
                ]);
            })->name('dashboard');

            Route::get('/users', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'administrator',
                ];
                
                $usersQuery = \App\Models\User::with('role');
                if ($user->organization_id) {
                    $usersQuery->where('organization_id', $user->organization_id);
                }

                $users = $usersQuery->get()->map(function($u) {
                    return [
                        'id' => $u->id,
                        'first_name' => $u->first_name,
                        'last_name' => $u->last_name,
                        'email' => $u->email,
                        'username' => $u->username,
                        'role' => $u->role->slug ?? 'student',
                        'is_active' => $u->is_active,
                        'created_at' => $u->created_at,
                    ];
                });
                
                $roles = \App\Models\Role::all();
                
                return Inertia::render('Admin/Users', [
                    'user' => $userData,
                    'users' => $users,
                    'roles' => $roles
                ]);
            })->name('users');

            Route::get('/settings', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'administrator',
                ];

                $userQuery = User::query();
                $questionnaireQuery = Questionnaire::query();
                $assignmentQuery = DB::table('questionnaire_assignments');

                if ($user->organization_id) {
                    $userQuery->where('organization_id', $user->organization_id);
                    $questionnaireQuery->where('organization_id', $user->organization_id);
                    $assignmentQuery->where('organization_id', $user->organization_id);
                }

                $stats = [
                    'total_users' => $userQuery->count(),
                    'active_students' => $userQuery->whereHas('role', function ($q) {
                        $q->where('slug', 'student');
                    })->where('is_active', true)->count(),
                    'active_assignments' => $assignmentQuery->count(),
                    'total_questionnaires' => $questionnaireQuery->count(),
                ];

                $roles = Role::all()->map(function ($role) {
                    return [
                        'id' => $role->id,
                        'name' => $role->name,
                        'slug' => $role->slug,
                        'permission_count' => count($role->permissions ?? []),
                    ];
                });

                return Inertia::render('Admin/Settings', [
                    'user' => $userData,
                    'stats' => $stats,
                    'appName' => config('app.name'),
                    'appEnv' => config('app.env'),
                    'phpVersion' => phpversion(),
                    'laravelVersion' => app()->version(),
                    'roles' => $roles,
                ]);
            })->name('settings');

            Route::post('/settings/cache-clear', function () {
                Artisan::call('config:clear');
                Artisan::call('cache:clear');
                Artisan::call('route:clear');
                Artisan::call('view:clear');

                return redirect()->route('admin.settings')->with('success', 'Application cache and configuration cleared successfully.');
            })->name('settings.cache_clear');

            Route::get('/assignments', function () {
                $user = auth()->user();
                $user->load('role');
                $userData = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'role' => $user->role->slug ?? 'administrator',
                ];

                $studentsQuery = User::whereHas('role', function ($q) {
                    $q->where('slug', 'student');
                })->where('is_active', true);

                if ($user->organization_id) {
                    $studentsQuery->where('organization_id', $user->organization_id);
                }

                $students = $studentsQuery->orderBy('first_name')->get()->map(function ($student) {
                    return [
                        'id' => $student->id,
                        'first_name' => $student->first_name,
                        'last_name' => $student->last_name,
                        'email' => $student->email,
                        'organization_id' => $student->organization_id,
                    ];
                });

                // Allow admins to assign questionnaires across organizations
                $questionnaires = Questionnaire::orderBy('title')->get()->map(function ($questionnaire) {
                    return [
                        'id' => $questionnaire->id,
                        'title' => $questionnaire->title,
                        'status' => $questionnaire->status,
                        'organization_id' => $questionnaire->organization_id,
                    ];
                });

                $assignments = DB::table('questionnaire_assignments as qa')
                    ->join('users as student', 'qa.user_id', '=', 'student.id')
                    ->join('questionnaires as q', 'qa.questionnaire_id', '=', 'q.id')
                    ->join('users as assigner', 'qa.assigned_by', '=', 'assigner.id')
                    ->select(
                        'qa.id',
                        'qa.assigned_at',
                        'qa.due_date',
                        'qa.is_mandatory',
                        'qa.notes',
                        'student.id as student_id',
                        'student.first_name as student_first_name',
                        'student.last_name as student_last_name',
                        'q.id as questionnaire_id',
                        'q.title as questionnaire_title',
                        'assigner.first_name as assigner_first_name',
                        'assigner.last_name as assigner_last_name'
                    )
                    ->when($user->organization_id, function ($query) use ($user) {
                        $query->where('student.organization_id', $user->organization_id);
                    })
                    ->orderBy('qa.assigned_at', 'desc')
                    ->get()
                    ->map(function ($assignment) {
                        return [
                            'id' => $assignment->id,
                            'assigned_at' => $assignment->assigned_at,
                            'due_date' => $assignment->due_date,
                            'is_mandatory' => (bool) $assignment->is_mandatory,
                            'notes' => $assignment->notes,
                            'student_name' => $assignment->student_first_name . ' ' . $assignment->student_last_name,
                            'questionnaire_title' => $assignment->questionnaire_title,
                            'assigned_by' => $assignment->assigner_first_name . ' ' . $assignment->assigner_last_name,
                        ];
                    });

                $organizationsQuery = \App\Models\Organization::orderBy('name');
                if ($user->organization_id) {
                    $organizationsQuery->where('id', $user->organization_id);
                }
                $organizations = $organizationsQuery->get(['id', 'name']);

                return Inertia::render('Admin/Assignments', [
                    'user' => $userData,
                    'students' => $students,
                    'questionnaires' => $questionnaires,
                    'assignments' => $assignments,
                    'organizations' => $organizations,
                ]);
            })->name('assignments');

            Route::post('/assignments', function (Request $request) {
                $assigner = auth()->user();
                $questionnaire = Questionnaire::findOrFail($request->questionnaire_id);

                $studentIds = [];

                // 1. Target mode: Organization
                if ($request->assignment_mode === 'organization' || ($request->has('organization_ids') && is_array($request->organization_ids) && !empty($request->organization_ids))) {
                    $request->validate([
                        'organization_ids' => 'required|array',
                        'organization_ids.*' => 'exists:organizations,id',
                        'questionnaire_id' => 'required|exists:questionnaires,id',
                        'due_date' => 'nullable|date',
                        'is_mandatory' => 'boolean',
                        'notes' => 'nullable|string|max:1000',
                    ]);

                    $studentsQuery = User::whereHas('role', function ($q) {
                        $q->where('slug', 'student');
                    })->where('is_active', true)
                      ->whereIn('organization_id', $request->organization_ids);

                    if ($assigner->organization_id) {
                        $studentsQuery->where('organization_id', $assigner->organization_id);
                    }

                    $studentIds = $studentsQuery->pluck('id')->toArray();
                }
                // 2. If 'all_students' is selected via user_id or in student_ids array or assignment_mode === 'all'
                elseif ($request->assignment_mode === 'all' || $request->user_id === 'all_students' || (is_array($request->student_ids) && in_array('all_students', $request->student_ids))) {
                    $request->validate([
                        'questionnaire_id' => 'required|exists:questionnaires,id',
                        'due_date' => 'nullable|date',
                        'is_mandatory' => 'boolean',
                        'notes' => 'nullable|string|max:1000',
                    ]);

                    $studentsQuery = User::whereHas('role', function ($q) {
                        $q->where('slug', 'student');
                    })->where('is_active', true);

                    if ($assigner->organization_id) {
                        $studentsQuery->where('organization_id', $assigner->organization_id);
                    }

                    $studentIds = $studentsQuery->pluck('id')->toArray();
                } 
                // 3. If an array of student_ids is passed
                elseif ($request->assignment_mode === 'individual' || ($request->has('student_ids') && is_array($request->student_ids) && !empty($request->student_ids))) {
                    $request->validate([
                        'student_ids' => 'required|array',
                        'student_ids.*' => 'exists:users,id',
                        'questionnaire_id' => 'required|exists:questionnaires,id',
                        'due_date' => 'nullable|date',
                        'is_mandatory' => 'boolean',
                        'notes' => 'nullable|string|max:1000',
                    ]);
                    $studentIds = $request->student_ids;
                }
                // 4. Fallback to single user_id for backward compatibility and tests
                else {
                    $request->validate([
                        'user_id' => 'required|exists:users,id',
                        'questionnaire_id' => 'required|exists:questionnaires,id',
                        'due_date' => 'nullable|date',
                        'is_mandatory' => 'boolean',
                        'notes' => 'nullable|string|max:1000',
                    ]);
                    $studentIds = [$request->user_id];
                }

                if (empty($studentIds)) {
                    return redirect()->route('admin.assignments')->withErrors(['message' => 'Please select at least one student.']);
                }

                $assignedCount = 0;
                foreach ($studentIds as $studentId) {
                    $student = User::find($studentId);
                    if (!$student) continue;

                    if ($assigner->organization_id && (int)$student->organization_id !== (int)$assigner->organization_id) {
                        continue; // skip if scoped organization check fails
                    }

                    $exists = DB::table('questionnaire_assignments')
                        ->where('user_id', $studentId)
                        ->where('questionnaire_id', $request->questionnaire_id)
                        ->exists();

                    if (!$exists) {
                        DB::table('questionnaire_assignments')->insert([
                            'questionnaire_id' => $request->questionnaire_id,
                            'user_id' => $studentId,
                            'assigned_by' => $assigner->id,
                            'organization_id' => $questionnaire->organization_id ?? $student->organization_id ?? $assigner->organization_id,
                            'assigned_at' => now(),
                            'due_date' => $request->due_date ? \Carbon\Carbon::parse($request->due_date) : null,
                            'is_mandatory' => $request->boolean('is_mandatory'),
                            'notes' => $request->notes,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $assignedCount++;
                    } else {
                        DB::table('questionnaire_assignments')
                            ->where('user_id', $studentId)
                            ->where('questionnaire_id', $request->questionnaire_id)
                            ->update([
                                'assigned_by' => $assigner->id,
                                'due_date' => $request->due_date ? \Carbon\Carbon::parse($request->due_date) : null,
                                'is_mandatory' => $request->boolean('is_mandatory'),
                                'notes' => $request->notes,
                                'assigned_at' => now(),
                                'updated_at' => now(),
                            ]);
                        $assignedCount++;
                    }
                }

                return redirect()->route('admin.assignments')->with('success', "Questionnaire successfully assigned to {$assignedCount} student(s).");
            })->name('assignments.store');

            Route::post('/assignments/{assignment}/revoke', function ($assignment) {
                DB::table('questionnaire_assignments')->where('id', $assignment)->delete();
                return redirect()->route('admin.assignments')->with('success', 'Assignment revoked successfully.');
            })->name('assignments.revoke');

            Route::post('/users', function (Request $request) {
                $request->validate([
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'required|string|max:255',
                    'username' => 'required|string|max:255|unique:users,username',
                    'email' => 'required|email|max:255|unique:users,email',
                    'role_id' => 'required|exists:roles,id',
                    'password' => 'nullable|string|min:8',
                ]);

                User::create([
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'username' => $request->username,
                    'email' => $request->email,
                    'role_id' => $request->role_id,
                    'organization_id' => auth()->user()->organization_id,
                    'is_active' => true,
                    'password' => Hash::make($request->password ?? 'Password123!'),
                ]);

                return redirect()->route('admin.users')->with('success', 'User created successfully.');
            })->name('users.store');

            Route::post('/users/{user}/update', function (Request $request, User $user) {
                if (auth()->user()->organization_id && (int)$user->organization_id !== (int)auth()->user()->organization_id) {
                    abort(404);
                }

                $request->validate([
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'required|string|max:255',
                    'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
                    'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
                    'role_id' => 'required|exists:roles,id',
                    'is_active' => 'boolean',
                ]);

                $user->update([
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'username' => $request->username,
                    'email' => $request->email,
                    'role_id' => $request->role_id,
                    'is_active' => $request->boolean('is_active'),
                ]);

                return redirect()->route('admin.users')->with('success', 'User updated successfully.');
            })->name('users.update');

            Route::post('/users/{user}/toggle-status', function (User $user) {
                if (auth()->user()->organization_id && (int)$user->organization_id !== (int)auth()->user()->organization_id) {
                    abort(404);
                }
                $user->update(['is_active' => !$user->is_active]);
                return redirect()->route('admin.users')->with('success', 'User status updated successfully.');
            })->name('users.toggle_status');

            Route::post('/users/{user}/delete', function (User $user) {
                if (auth()->user()->organization_id && (int)$user->organization_id !== (int)auth()->user()->organization_id) {
                    abort(404);
                }
                $user->delete();
                return redirect()->route('admin.users')->with('success', 'User removed successfully.');
            })->name('users.delete');
        });
    });
    
});