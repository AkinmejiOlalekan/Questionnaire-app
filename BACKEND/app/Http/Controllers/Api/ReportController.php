<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Questionnaire;
use App\Models\Attempt;
use App\Services\GradingService;

class ReportController extends Controller
{
    protected $gradingService;

    public function __construct(GradingService $gradingService)
    {
        $this->gradingService = $gradingService;
    }

    public function studentResults()
    {
        $user = auth()->user();
        
        $results = Attempt::where('user_id', $user->id)
            ->where('status', 'completed')
            ->where('results_published', true)
            ->with(['questionnaire', 'responses.question', 'responses.selectedOptions'])
            ->latest('completed_at')
            ->get()
            ->map(function ($attempt) use ($user) {
                $finalScore = $this->gradingService->calculateFinalScore(
                    $user->id, 
                    $attempt->questionnaire_id
                );
                
                return [
                    'questionnaire' => [
                        'id' => $attempt->questionnaire?->id,
                        'title' => $attempt->questionnaire?->title ?? 'Unknown',
                    ],
                    'attempt_number' => $attempt->attempt_number,
                    'score' => $finalScore ?? $attempt->total_score,
                    'max_score' => $attempt->max_possible_score,
                    'percentage' => $attempt->max_possible_score > 0 
                        ? round(($finalScore ?? $attempt->total_score) / $attempt->max_possible_score * 100, 2)
                        : 0,
                    'passed' => $attempt->passed,
                    'completed_at' => $attempt->completed_at,
                    'time_spent_minutes' => round($attempt->time_spent_seconds / 60, 1),
                    'questions' => $attempt->responses->map(function ($response) {
                        $question = $response->question;
                        $data = [
                            'id' => $question->id,
                            'text' => $question->text,
                            'type' => $question->type,
                            'points_scored' => $response->score ?? 0,
                            'max_points' => $response->max_score,
                            'is_correct' => $response->is_correct,
                        ];
                        
                        if ($question->type !== 'free_text') {
                            $data['student_answers'] = $response->selectedOptions->pluck('text');
                            $data['correct_answers'] = $question->getCorrectOptions()->pluck('text');
                        } else {
                            $data['student_answer'] = $response->text_response;
                            $data['feedback'] = $response->manualGrade->feedback ?? null;
                        }
                        
                        $data['explanation'] = $question->explanation;
                        
                        return $data;
                    }),
                ];
            });
        
        return response()->json(['data' => $results]);
    }

    public function questionnaireReport(Questionnaire $questionnaire)
    {
        $attempts = Attempt::where('questionnaire_id', $questionnaire->id)
            ->where('status', 'completed')
            ->where('results_published', true)
            ->with('user')
            ->get();
        
        if ($attempts->isEmpty()) {
            return response()->json(['message' => 'No completed attempts']);
        }
        
        $scores = $attempts->pluck('total_score')->filter();
        $passingScore = $questionnaire->passing_score ?? 0;
        
        $report = [
            'questionnaire_title' => $questionnaire->title,
            'total_students' => $attempts->unique('user_id')->count(),
            'total_attempts' => $attempts->count(),
            'average_score' => $scores->avg(),
            'median_score' => $scores->median(),
            'highest_score' => $scores->max(),
            'lowest_score' => $scores->min(),
            'standard_deviation' => $this->calculateSD($scores->toArray()),
            'pass_rate' => $passingScore > 0 
                ? round($attempts->where('total_score', '>=', $passingScore)->count() / $attempts->count() * 100, 2)
                : null,
            'question_performance' => $this->getQuestionPerformance($questionnaire, $attempts),
            'student_results' => $attempts->map(function ($attempt) {
                return [
                    'student_name' => $attempt->user->full_name,
                    'score' => $attempt->total_score,
                    'percentage' => round($attempt->total_score / $attempt->max_possible_score * 100, 2),
                    'time_spent_minutes' => round($attempt->time_spent_seconds / 60, 1),
                ];
            }),
        ];
        
        return response()->json(['data' => $report]);
    }

    private function getQuestionPerformance(Questionnaire $questionnaire, $attempts)
    {
        return $questionnaire->questions->map(function ($question) use ($attempts) {
            $responses = \App\Models\Response::whereIn('attempt_id', $attempts->pluck('id'))
                ->where('question_id', $question->id)
                ->get();
            
            $correctCount = $responses->where('is_correct', true)->count();
            $totalCount = $responses->count();
            
            return [
                'question_id' => $question->id,
                'question_text' => \Str::limit($question->text, 100),
                'type' => $question->type,
                'correct_answers' => $correctCount,
                'total_answers' => $totalCount,
                'success_rate' => $totalCount > 0 ? round($correctCount / $totalCount * 100, 2) : 0,
                'average_score' => $responses->avg('score'),
            ];
        });
    }

    private function calculateSD($scores)
    {
        $count = count($scores);
        if ($count <= 1) return 0;
        
        $mean = array_sum($scores) / $count;
        $variance = array_sum(array_map(fn($score) => pow($score - $mean, 2), $scores)) / $count;
        
        return round(sqrt($variance), 2);
    }
}