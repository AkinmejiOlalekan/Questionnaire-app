<?php

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Rule;
use Inertia\Inertia;
use App\Http\Controllers\Api\AuthController;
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
        return Inertia::render('Auth/Register');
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
                    'total_questions' => \App\Models\Question::count(),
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
                        return [
                            'id' => $a->id,
                            'description' => "{$a->user->first_name} {$a->user->last_name} submitted '{$a->questionnaire->title}'",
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
            $questionnaires = \App\Models\Questionnaire::where('status', 'active')
                ->withCount('questions')
                ->get()
                ->map(function ($q) use ($user) {
                    $attemptsUsed = \App\Models\Attempt::where('user_id', $user->id)
                        ->where('questionnaire_id', $q->id)
                        ->count();
                    
                    $now = now();
                    $isAvailable = true;
                    
                    if ($q->available_from && $now < $q->available_from) {
                        $isAvailable = false;
                    }
                    if ($q->available_until && $now > $q->available_until) {
                        $isAvailable = false;
                    }
                    
                    return [
                        'id' => $q->id,
                        'title' => $q->title,
                        'description' => $q->description,
                        'total_questions' => $q->questions_count,
                        'time_limit_minutes' => $q->time_limit_minutes ?? 30,
                        'max_attempts' => 3,
                        'attempts_used' => $attemptsUsed,
                        'can_attempt' => $attemptsUsed < 3 && $isAvailable && $q->status === 'active',
                        'is_available' => $isAvailable,
                        'available_from' => $q->available_from,
                        'available_until' => $q->available_until,
                        'has_attempts' => $attemptsUsed > 0,
                    ];
                });
            
            $completedAttempts = \App\Models\Attempt::where('user_id', $user->id)
                ->where('status', 'completed')
                ->with('questionnaire')
                ->get();
            
            $stats = [
                'total_questionnaires' => $questionnaires->count(),
                'completed' => $completedAttempts->count(),
                'average_score' => $completedAttempts->avg('total_score') ? round($completedAttempts->avg('total_score'), 2) : 0,
            ];
            
            $recentResults = $completedAttempts->take(5)->map(function ($attempt) {
                return [
                    'id' => $attempt->id,
                    'questionnaire_title' => $attempt->questionnaire->title ?? 'Unknown',
                    'score' => round($attempt->total_score ?? 0, 2),
                    'completed_at' => $attempt->completed_at,
                    'status' => $attempt->passed ? 'passed' : 'failed',
                ];
            });
            
            return Inertia::render('Student/Dashboard', [
                'user' => $userData,
                'availableQuestionnaires' => $questionnaires,
                'recentResults' => $recentResults,
                'stats' => $stats,
            ]);
        })->name('dashboard');

        // Student Routes
        Route::prefix('student')->name('student.')->group(function () {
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
                
                // Fetch questionnaires
                $questionnaires = \App\Models\Questionnaire::where('status', 'active')
                    ->withCount('questions')
                    ->get()
                    ->map(function ($q) use ($user) {
                        $attemptsUsed = \App\Models\Attempt::where('user_id', $user->id)
                            ->where('questionnaire_id', $q->id)
                            ->count();
                        
                        $now = now();
                        $isAvailable = true;
                        
                        if ($q->available_from && $now < $q->available_from) {
                            $isAvailable = false;
                        }
                        if ($q->available_until && $now > $q->available_until) {
                            $isAvailable = false;
                        }
                        
                        return [
                            'id' => $q->id,
                            'title' => $q->title,
                            'description' => $q->description,
                            'total_questions' => $q->questions_count,
                            'time_limit_minutes' => $q->time_limit_minutes ?? 30,
                            'max_attempts' => 3,
                            'attempts_used' => $attemptsUsed,
                            'can_attempt' => $attemptsUsed < 3 && $isAvailable && $q->status === 'active',
                            'is_available' => $isAvailable,
                            'available_from' => $q->available_from,
                            'available_until' => $q->available_until,
                            'has_attempts' => $attemptsUsed > 0,
                        ];
                    });
                
                $completedAttempts = \App\Models\Attempt::where('user_id', $user->id)
                    ->where('status', 'completed')
                    ->with('questionnaire')
                    ->get();
                
                $stats = [
                    'total_questionnaires' => $questionnaires->count(),
                    'completed' => $completedAttempts->count(),
                    'average_score' => $completedAttempts->avg('total_score') ? round($completedAttempts->avg('total_score'), 2) : 0,
                ];
                
                $recentResults = $completedAttempts->take(5)->map(function ($attempt) {
                    return [
                        'id' => $attempt->id,
                        'questionnaire_title' => $attempt->questionnaire->title ?? 'Unknown',
                        'score' => round($attempt->total_score ?? 0, 2),
                        'completed_at' => $attempt->completed_at,
                        'status' => $attempt->passed ? 'passed' : 'failed',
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
                
                // Fetch all available questionnaires
                $questionnaires = \App\Models\Questionnaire::where('status', 'active')
                    ->withCount('questions')
                    ->get()
                    ->map(function ($q) use ($user) {
                        $attemptsUsed = \App\Models\Attempt::where('user_id', $user->id)
                            ->where('questionnaire_id', $q->id)
                            ->count();
                        
                        $now = now();
                        $isAvailable = true;
                        
                        if ($q->available_from && $now < $q->available_from) {
                            $isAvailable = false;
                        }
                        if ($q->available_until && $now > $q->available_until) {
                            $isAvailable = false;
                        }
                        
                        return [
                            'id' => $q->id,
                            'title' => $q->title,
                            'description' => $q->description,
                            'total_questions' => $q->questions_count,
                            'time_limit_minutes' => $q->time_limit_minutes ?? 30,
                            'max_attempts' => 3,
                            'attempts_used' => $attemptsUsed,
                            'can_attempt' => $attemptsUsed < 3 && $isAvailable && $q->status === 'active',
                            'is_available' => $isAvailable,
                            'available_from' => $q->available_from,
                            'available_until' => $q->available_until,
                            'has_attempts' => $attemptsUsed > 0,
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
                $request->validate([
                    'questionnaire_id' => 'required|exists:questionnaires,id'
                ]);
                
                $user = auth()->user();
                $questionnaire = \App\Models\Questionnaire::find($request->questionnaire_id);
                
                $now = now();
                if ($questionnaire->available_from && $now < $questionnaire->available_from) {
                    return back()->withErrors(['message' => 'This questionnaire is not yet available. Available from: ' . $questionnaire->available_from]);
                }
                
                if ($questionnaire->available_until && $now > $questionnaire->available_until) {
                    return back()->withErrors(['message' => 'This questionnaire is no longer available. Deadline was: ' . $questionnaire->available_until]);
                }
                
                if ($questionnaire->status !== 'active') {
                    return back()->withErrors(['message' => 'This questionnaire is not currently active.']);
                }
                
                $maxAttempts = 3;
                $attemptsUsed = \App\Models\Attempt::where('user_id', $user->id)
                    ->where('questionnaire_id', $questionnaire->id)
                    ->count();
                    
                if ($attemptsUsed >= $maxAttempts) {
                    return back()->withErrors(['message' => 'You have used all ' . $maxAttempts . ' attempts for this questionnaire']);
                }
                
                $existingAttempt = \App\Models\Attempt::where('user_id', $user->id)
                    ->where('questionnaire_id', $questionnaire->id)
                    ->where('status', 'in_progress')
                    ->first();
                    
                if ($existingAttempt) {
                    return redirect()->route('student.take-test', ['attempt' => $existingAttempt->id])
                        ->with('info', 'Resuming your previous attempt');
                }
                
                $attemptNumber = $attemptsUsed + 1;
                
                $attempt = \App\Models\Attempt::create([
                    'user_id' => $user->id,
                    'questionnaire_id' => $questionnaire->id,
                    'attempt_number' => $attemptNumber,
                    'started_at' => now(),
                    'status' => 'in_progress',
                    'progress_data' => json_encode(['current_question_index' => 0, 'responses' => []]),
                ]);
                
                return redirect()->route('student.take-test', ['attempt' => $attempt->id])
                    ->with('success', 'Test started successfully!');
            })->name('attempts.start');
            
            // Save progress route
            Route::post('/attempts/{attempt}/save-progress', function (Request $request, $attemptId) {
                $attempt = \App\Models\Attempt::findOrFail($attemptId);
                
                if ($attempt->user_id !== auth()->id()) {
                    return response()->json(['error' => 'Unauthorized'], 403);
                }
                
                $progressData = json_decode($attempt->progress_data, true) ?? [];
                $progressData['responses'] = $request->responses;
                $progressData['current_question_index'] = $request->current_question_index;
                
                $attempt->update([
                    'progress_data' => json_encode($progressData),
                ]);
                
                return response()->json(['message' => 'Progress saved successfully']);
            })->name('attempts.save-progress');
            
            // Complete attempt route
            Route::post('/attempts/{attempt}/complete', function (Request $request, $attemptId) {
                $attempt = \App\Models\Attempt::findOrFail($attemptId);
                
                if ($attempt->user_id !== auth()->id()) {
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
                                $correctOptions = json_decode($question->correct_options, true) ?? [];
                                $selectedOptions = $userResponse['selected_options'];
                                
                                if ($question->type === 'single_choice') {
                                    if (isset($selectedOptions[0]) && $selectedOptions[0] == ($correctOptions[0] ?? null)) {
                                        $totalScore += $question->points ?? 1;
                                    }
                                } else {
                                    // Multiple choice scoring
                                    $correctCount = count(array_intersect($selectedOptions, $correctOptions));
                                    $totalOptions = count($correctOptions);
                                    
                                    if ($totalOptions > 0) {
                                        $partialScore = ($correctCount / $totalOptions) * ($question->points ?? 1);
                                        $totalScore += $partialScore;
                                    }
                                }
                            }
                        }
                    }
                }
                
                $finalScore = $maxScore > 0 ? ($totalScore / $maxScore) * 100 : 0;
                $passed = $finalScore >= ($attempt->questionnaire->passing_score ?? 50);
                
                $attempt->update([
                    'completed_at' => now(),
                    'status' => 'completed',
                    'auto_score' => round($finalScore, 2),
                    'total_score' => round($finalScore, 2),
                    'max_possible_score' => $maxScore,
                    'passed' => $passed,
                    'time_spent_seconds' => $request->time_spent_seconds ?? null,
                ]);
                
                return redirect()->route('student.results')->with('success', 'Test submitted successfully! Your score: ' . round($finalScore, 2) . '%');
            })->name('attempts.complete');

            Route::get('/take/{attempt}', function ($attemptId) {
                $user = auth()->user();
                $user->load('role');
                $attempt = \App\Models\Attempt::with('questionnaire.questions')->findOrFail($attemptId);
                
                if ($attempt->user_id !== $user->id) {
                    return redirect()->route('student.dashboard')->withErrors(['error' => 'Unauthorized access']);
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
                
                return Inertia::render('Student/TakeTest', [
                    'attempt' => $attempt,
                    'questionnaire' => $attempt->questionnaire,
                    'user' => $userData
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
                    ->with('questionnaire')
                    ->orderBy('completed_at', 'desc')
                    ->get()
                    ->map(function ($attempt) {
                        return [
                            'id' => $attempt->id,
                            'questionnaire_title' => $attempt->questionnaire->title,
                            'score' => round($attempt->total_score ?? 0, 2),
                            'passed' => $attempt->passed,
                            'completed_at' => $attempt->completed_at,
                        ];
                    });
                
                return Inertia::render('Student/Results', [
                    'user' => $userData,
                    'attempts' => $completedAttempts
                ]);
            })->name('results');
        });

        // Examiner Routes
        Route::prefix('examiner')->name('examiner.')->group(function () {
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
                
                $stats = [
                    'total_questionnaires' => \App\Models\Questionnaire::where('created_by', $user->id)->count(),
                    'total_questions' => \App\Models\Question::count(),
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
                        return [
                            'id' => $a->id,
                            'description' => "{$a->user->first_name} {$a->user->last_name} submitted '{$a->questionnaire->title}'",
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
                
                $questionnaires = \App\Models\Questionnaire::where('created_by', $user->id)
                    ->withCount('questions')
                    ->get();
                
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
                
                $questions = \App\Models\Question::all();
                
                return Inertia::render('Examiner/Questions', [
                    'user' => $userData,
                    'questions' => $questions
                ]);
            })->name('questions');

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
                
                $pendingGrading = \App\Models\Attempt::whereHas('questionnaire', function($q) use ($user) {
                        $q->where('created_by', $user->id);
                    })
                    ->where('status', 'completed')
                    ->whereNull('total_score')
                    ->with('user', 'questionnaire')
                    ->get();
                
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
                
                $reports = \App\Models\Attempt::whereHas('questionnaire', function($q) use ($user) {
                        $q->where('created_by', $user->id);
                    })
                    ->where('status', 'completed')
                    ->with('user', 'questionnaire')
                    ->get()
                    ->groupBy('questionnaire_id');
                
                return Inertia::render('Examiner/Reports', [
                    'user' => $userData,
                    'reports' => $reports
                ]);
            })->name('reports');
        });

        // Administrator Routes
        Route::prefix('admin')->name('admin.')->group(function () {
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
                
                $users = \App\Models\User::with('role')->get()->map(function($u) {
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
                
                return Inertia::render('Admin/Settings', [
                    'user' => $userData,
                ]);
            })->name('settings');
        });
    });
    
});