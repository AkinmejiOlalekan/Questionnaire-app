<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Questionnaire;
use App\Models\Attempt;
use App\Models\Response;
use App\Models\ResponseOption;
use App\Services\GradingService;
use App\Http\Requests\SubmitResponseRequest;
use App\Http\Requests\StartAttemptRequest;

class StudentController extends Controller
{
    protected $gradingService;

    public function __construct(GradingService $gradingService)
    {
        $this->gradingService = $gradingService;
    }

    public function questionnaires()
    {
        $user = auth()->user();
        
        $questionnaires = Questionnaire::whereHas('assignments', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->when($user->organization_id, function ($query) use ($user) {
            $query->where(function ($q) use ($user) {
                $q->where('organization_id', $user->organization_id)
                  ->orWhereNull('organization_id');
            });
        })
        ->where('status', 'published')
        ->with(['attempts' => function ($query) use ($user) {
            $query->where('user_id', $user->id);
        }])
        ->get()
        ->map(function ($questionnaire) use ($user) {
            $attempts = $questionnaire->attempts;
            $policy = $questionnaire->retakePolicies()->where('user_id', $user->id)->first();
            $maxAttempts = $policy ? $policy->max_attempts : 1;

            return [
                'id' => $questionnaire->id,
                'title' => $questionnaire->title,
                'description' => $questionnaire->description,
                'time_limit_minutes' => $questionnaire->time_limit_minutes,
                'available_until' => $questionnaire->available_until,
                'total_questions' => $questionnaire->questions()->count(),
                'attempts_used' => $attempts->count(),
                'max_attempts' => $maxAttempts,
                'can_attempt' => $attempts->count() < $maxAttempts && $questionnaire->isAvailable(),
                'is_available' => $questionnaire->isAvailable(),
                'latest_attempt' => $attempts->last(),
            ];
        });
        
        return response()->json(['data' => $questionnaires]);
    }

    public function startAttempt(StartAttemptRequest $request)
    {
        $user = auth()->user();
        $questionnaire = Questionnaire::findOrFail($request->questionnaire_id);

        if ($user->organization_id && $questionnaire->organization_id !== null && (int)$questionnaire->organization_id !== (int)$user->organization_id) {
            return response()->json(['message' => 'You are not authorized to access this questionnaire'], 403);
        }

        if (!$questionnaire->assignments()->where('user_id', $user->id)->exists()) {
            return response()->json(['message' => 'You are not assigned to this questionnaire'], 403);
        }

        // Check availability
        if (!$questionnaire->isAvailable()) {
            return response()->json(['message' => 'Questionnaire is not available'], 403);
        }
        
        // Check retake policy
        $attemptsCount = Attempt::where('user_id', $user->id)
            ->where('questionnaire_id', $questionnaire->id)
            ->count();
        
        $policy = $questionnaire->retakePolicies()->where('user_id', $user->id)->first();
        $maxAttempts = $policy ? $policy->max_attempts : 1;
        
        if ($attemptsCount >= $maxAttempts) {
            return response()->json(['message' => 'Maximum attempts reached'], 403);
        }
        
        // Check cooling off period
        if ($policy && $policy->cooling_off_hours) {
            $lastAttempt = Attempt::where('user_id', $user->id)
                ->where('questionnaire_id', $questionnaire->id)
                ->latest('completed_at')
                ->first();
            
            if ($lastAttempt && $lastAttempt->completed_at) {
                $coolingOffEnd = $lastAttempt->completed_at->addHours($policy->cooling_off_hours);
                if (now()->lt($coolingOffEnd)) {
                    return response()->json([
                        'message' => 'Cooling off period not ended',
                        'available_at' => $coolingOffEnd
                    ], 403);
                }
            }
        }
        
        // Check for in-progress attempt
        $inProgress = Attempt::where('user_id', $user->id)
            ->where('questionnaire_id', $questionnaire->id)
            ->where('status', 'in_progress')
            ->first();
        
        if ($inProgress) {
            // Check if timed out
            $startedAt = $inProgress->started_at;
            $timeLimit = $questionnaire->time_limit_minutes * 60;
            if (now()->diffInSeconds($startedAt) > $timeLimit) {
                $inProgress->update(['status' => 'timed_out']);
                $this->gradingService->updateAttemptScore($inProgress);
            } else {
                return response()->json([
                    'message' => 'You have an in-progress attempt',
                    'attempt' => $inProgress->load('responses')
                ]);
            }
        }
        
        // Create new attempt
        $questions = $this->getQuestionsForAttempt($questionnaire);
        
        $attempt = Attempt::create([
            'questionnaire_id' => $questionnaire->id,
            'user_id' => $user->id,
            'attempt_number' => $attemptsCount + 1,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);
        
        return response()->json([
            'message' => 'Attempt started',
            'attempt' => $attempt,
            'questions' => $questions,
            'time_limit_seconds' => $questionnaire->time_limit_minutes * 60,
        ]);
    }

    public function submitResponse(SubmitResponseRequest $request, Attempt $attempt)
    {
        // Verify attempt belongs to user and is in progress
        if ($attempt->user_id != auth()->id() || $attempt->status !== 'in_progress') {
            return response()->json(['message' => 'Invalid attempt'], 403);
        }
        
        // Check time limit
        $questionnaire = $attempt->questionnaire;
        $timeLimit = $questionnaire->time_limit_minutes * 60;
        $elapsed = now()->diffInSeconds($attempt->started_at);
        
        if ($elapsed > $timeLimit) {
            $attempt->update(['status' => 'timed_out']);
            return response()->json(['message' => 'Time limit exceeded'], 403);
        }
        
        \DB::transaction(function () use ($request, $attempt) {
            // Create or update response
            $response = Response::updateOrCreate(
                [
                    'attempt_id' => $attempt->id,
                    'question_id' => $request->question_id,
                ],
                [
                    'question_type' => $request->question_type,
                    'text_response' => $request->text_response,
                    'answered_at' => now(),
                    'time_spent_seconds' => $request->time_spent_seconds,
                ]
            );
            
            // Handle options for choice-based questions
            if (in_array($request->question_type, ['single_choice', 'multiple_choice'])) {
                $response->selectedOptions()->delete();
                
                $selectedOptions = $request->selected_option_ids ?? [];
                foreach ($selectedOptions as $optionId) {
                    ResponseOption::create([
                        'response_id' => $response->id,
                        'question_option_id' => $optionId,
                        'selected' => true,
                    ]);
                }
                
                // Auto-grade choice questions
                $this->gradingService->autoGradeResponse($response);
            }
        });
        
        return response()->json(['message' => 'Response saved']);
    }

    public function completeAttempt(Attempt $attempt)
    {
        if ($attempt->user_id != auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        $questionnaire = $attempt->questionnaire;
        $elapsed = now()->diffInSeconds($attempt->started_at);
        
        $attempt->update([
            'status' => 'completed',
            'completed_at' => now(),
            'time_spent_seconds' => $elapsed,
        ]);
        
        // Auto-grade all responses
        foreach ($attempt->responses as $response) {
            if (!$response->is_graded && $response->question_type !== 'free_text') {
                $this->gradingService->autoGradeResponse($response);
            }
        }
        
        // Update attempt scores
        $this->gradingService->updateAttemptScore($attempt);
        
        // If no free-text questions, auto-publish
        $hasFreeText = $attempt->responses()->where('question_type', 'free_text')->exists();
        if (!$hasFreeText) {
            $attempt->update(['results_published' => true]);
        }
        
        return response()->json([
            'message' => 'Attempt completed',
            'auto_score' => $attempt->auto_score,
            'needs_manual_grading' => $hasFreeText,
        ]);
    }

    private function getQuestionsForAttempt(Questionnaire $questionnaire)
    {
        $questions = $questionnaire->questions()->with('options')->get();
        
        if ($questionnaire->shuffle_questions) {
            $questions = $questions->shuffle();
        }
        
        if ($questionnaire->shuffle_options) {
            $questions->each(function ($question) {
                $question->options = $question->options->shuffle();
            });
        }
        
        return $questions->map(function ($question) {
            return [
                'id' => $question->id,
                'type' => $question->type,
                'text' => $question->text,
                'points' => $question->pivot->points_override ?? $question->points,
                'options' => $question->type !== 'free_text' ? $question->options->map(function ($option) {
                    return [
                        'id' => $option->id,
                        'text' => $option->text,
                    ];
                }) : null,
                'max_words' => $question->max_words,
                'min_words' => $question->min_words,
            ];
        });
    }
}