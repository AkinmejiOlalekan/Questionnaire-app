<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Questionnaire;
use App\Models\Attempt;
use Illuminate\Support\Facades\DB;

$user = User::find(3);
if (!$user) {
    die("User 3 not found\n");
}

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

// Query from student.dashboard
$questionnaires = \App\Models\Questionnaire::whereHas('assignments', function ($query) use ($user) {
        $query->where('user_id', $user->id)
              ->when($user->organization_id, function ($query) use ($user) {
                  $query->where('organization_id', $user->organization_id);
              })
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
        
        $hasInProgress = \App\Models\Attempt::where('user_id', $user->id)
            ->where('questionnaire_id', $q->id)
            ->where('status', 'in_progress')
            ->exists();

        $completedAttemptsCount = \App\Models\Attempt::where('user_id', $user->id)
            ->where('questionnaire_id', $q->id)
            ->where('status', 'completed')
            ->count();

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
        
        $canAttempt = ($hasInProgress || ($completedAttemptsCount < $maxAttempts)) && $isAvailable;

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
            'available_from' => $q->available_from,
            'available_until' => $q->available_until,
            'has_attempts' => $completedAttemptsCount > 0,
            'due_date' => $dueDate ? $dueDate->toIso8601String() : null,
        ];
    });

$completedAttempts = \App\Models\Attempt::where('user_id', $user->id)
    ->where('status', 'completed')
    ->with('questionnaire')
    ->orderBy('completed_at', 'desc')
    ->get();

$visibleScores = $completedAttempts->map(function ($attempt) {
    $q = $attempt->questionnaire;
    $showScore = $attempt->results_published || ($q && $q->show_mcq_score_immediately);
    return $showScore ? ($attempt->total_score ?? $attempt->auto_score) : null;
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
    $showScore = $attempt->results_published || ($q && $q->show_mcq_score_immediately);
    return [
        'id' => $attempt->id,
        'questionnaire_title' => $q->title ?? 'Unknown',
        'score' => $showScore ? round($attempt->total_score ?? $attempt->auto_score, 2) : null,
        'completed_at' => $attempt->completed_at,
        'status' => $showScore ? ($attempt->passed ? 'passed' : 'failed') : 'pending',
        'results_published' => (bool)$showScore,
    ];
});

echo "=== dashboard outputs ===\n";
echo "availableQuestionnaires Count: " . count($questionnaires) . "\n";
echo "recentResults Count: " . count($recentResults) . "\n";
print_r($recentResults->toArray());
