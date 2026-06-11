<?php

namespace App\Services;

use App\Models\Attempt;
use App\Models\Response;
use App\Models\ResponseOption;
use App\Enums\MultipleChoiceScoring;

class GradingService
{
    public function autoGradeResponse(Response $response)
    {
        $question = $response->question;
        
        switch ($question->type) {
            case 'single_choice':
                return $this->gradeSingleChoice($response, $question);
            case 'multiple_choice':
                return $this->gradeMultipleChoice($response, $question);
            case 'free_text':
                return $this->handleFreeText($response);
        }
    }

    private function gradeSingleChoice(Response $response, $question)
    {
        $selectedOption = $response->selectedOptions()->first();
        $correctOption = $question->getCorrectOptions()->first();
        
        $isCorrect = $selectedOption && $correctOption && 
                    $selectedOption->question_option_id === $correctOption->id;
        
        $score = $isCorrect ? $question->points : 0;
        
        $response->update([
            'score' => $score,
            'max_score' => $question->points,
            'is_correct' => $isCorrect,
            'is_graded' => true,
        ]);
        
        return $score;
    }

    private function gradeMultipleChoice(Response $response, $question)
    {
        $selectedOptionIds = $response->selectedOptions()->pluck('question_option_id')->toArray();
        $correctOptionIds = $question->getCorrectOptions()->pluck('id')->toArray();
        $allOptionIds = $question->options()->pluck('id')->toArray();
        
        $maxScore = $question->points;
        $score = 0;
        
        switch ($question->multiple_choice_scoring) {
            case MultipleChoiceScoring::ALL_OR_NOTHING:
                sort($selectedOptionIds);
                sort($correctOptionIds);
                $isCorrect = $selectedOptionIds == $correctOptionIds;
                $score = $isCorrect ? $maxScore : 0;
                break;
                
            case MultipleChoiceScoring::PER_OPTION:
                $pointsPerOption = $maxScore / count($correctOptionIds);
                foreach ($selectedOptionIds as $optionId) {
                    if (in_array($optionId, $correctOptionIds)) {
                        $score += $pointsPerOption;
                    }
                }
                $score = min($score, $maxScore);
                break;
                
            case MultipleChoiceScoring::NEGATIVE_MARKING:
                $correctPoints = $question->correct_option_points ?? 1;
                $incorrectPenalty = $question->incorrect_option_penalty ?? 0.5;
                
                foreach ($allOptionIds as $optionId) {
                    $isCorrectOption = in_array($optionId, $correctOptionIds);
                    $isSelected = in_array($optionId, $selectedOptionIds);
                    
                    if ($isCorrectOption && $isSelected) {
                        $score += $correctPoints;
                    } elseif ($isCorrectOption && !$isSelected) {
                        // Missed correct option
                        $score -= $incorrectPenalty;
                    } elseif (!$isCorrectOption && $isSelected) {
                        // Selected incorrect option
                        $score -= $incorrectPenalty;
                    }
                }
                $score = max(0, min($score, $maxScore));
                break;
        }
        
        $response->update([
            'score' => $score,
            'max_score' => $maxScore,
            'is_correct' => $selectedOptionIds == $correctOptionIds,
            'is_graded' => true,
        ]);
        
        return $score;
    }

    private function handleFreeText(Response $response)
    {
        $response->update([
            'score' => null,
            'is_correct' => null,
            'is_graded' => false,
        ]);
        
        return 0; // No auto-score for free text
    }

    public function updateAttemptScore(Attempt $attempt)
    {
        $responses = $attempt->responses;
        
        $autoScore = $responses->where('question_type', '!=', 'free_text')->sum('score');
        $manualScore = $responses->where('question_type', 'free_text')->sum('score');
        $maxScore = $responses->sum('max_score');
        
        $allGraded = $responses->every(fn($r) => $r->is_graded);
        
        $attempt->update([
            'auto_score' => $autoScore,
            'manual_score' => $manualScore,
            'total_score' => $allGraded ? $autoScore + $manualScore : null,
            'max_possible_score' => $maxScore,
            'passed' => $allGraded ? ($attempt->total_score >= ($attempt->questionnaire?->passing_score ?? 0)) : null,
        ]);
    }

    public function calculateFinalScore($userId, $questionnaireId)
    {
        $policy = RetakePolicy::where('user_id', $userId)
            ->where('questionnaire_id', $questionnaireId)
            ->first();
        
        if (!$policy) {
            $attempt = Attempt::where('user_id', $userId)
                ->where('questionnaire_id', $questionnaireId)
                ->where('status', 'completed')
                ->latest('completed_at')
                ->first();
            
            return $attempt ? $attempt->total_score : null;
        }
        
        $completedAttempts = Attempt::where('user_id', $userId)
            ->where('questionnaire_id', $questionnaireId)
            ->where('status', 'completed')
            ->get();
        
        if ($completedAttempts->isEmpty()) {
            return null;
        }
        
        switch ($policy->score_retention) {
            case 'highest':
                return $completedAttempts->max('total_score');
            case 'latest':
                return $completedAttempts->sortByDesc('completed_at')->first()->total_score;
            case 'average':
                return $completedAttempts->avg('total_score');
        }
    }
}