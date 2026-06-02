<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Response;
use App\Models\Attempt;
use App\Models\ManualGrade;
use App\Services\GradingService;
use App\Http\Requests\GradeResponseRequest;

class GradingController extends Controller
{
    protected $gradingService;

    public function __construct(GradingService $gradingService)
    {
        $this->gradingService = $gradingService;
    }

    public function pendingGrades()
    {
        $pendingResponses = Response::where('question_type', 'free_text')
            ->where('is_graded', false)
            ->whereHas('attempt', function ($query) {
                $query->where('status', 'completed');
            })
            ->with(['question', 'attempt.user'])
            ->paginate(20);
        
        // Anonymize if blind grading
        $pendingResponses->getCollection()->transform(function ($response) {
            if ($response->question->grading_rubric) {
                // Don't reveal student identity if blind mode (default)
                $response->attempt->user->makeHidden(['username', 'first_name', 'last_name']);
            }
            return $response;
        });
        
        return response()->json($pendingResponses);
    }

    public function gradeResponse(GradeResponseRequest $request, Response $response)
    {
        if ($response->question_type !== 'free_text') {
            return response()->json(['message' => 'Can only grade free text responses'], 400);
        }
        
        \DB::transaction(function () use ($request, $response) {
            // Create manual grade
            ManualGrade::create([
                'response_id' => $response->id,
                'graded_by' => auth()->id(),
                'score' => $request->score,
                'feedback' => $request->feedback,
                'grading_notes' => $request->grading_notes,
                'is_blind_graded' => $request->is_blind_graded ?? true,
                'graded_at' => now(),
            ]);
            
            // Update response
            $response->update([
                'score' => $request->score,
                'max_score' => $response->max_score,
                'is_graded' => true,
                'is_correct' => $request->score >= ($response->max_score * 0.5), // 50% threshold
            ]);
            
            // Update attempt score
            $this->gradingService->updateAttemptScore($response->attempt);
        });
        
        return response()->json(['message' => 'Response graded successfully']);
    }

    public function publishResults(Attempt $attempt)
    {
        // Check all responses are graded
        $ungradedCount = $attempt->responses()->where('is_graded', false)->count();
        if ($ungradedCount > 0) {
            return response()->json([
                'message' => "Cannot publish: {$ungradedCount} responses still need grading"
            ], 400);
        }
        
        $attempt->update(['results_published' => true]);
        
        // Fire event for notifications
        event(new ResultsPublished($attempt));
        
        return response()->json(['message' => 'Results published']);
    }
}