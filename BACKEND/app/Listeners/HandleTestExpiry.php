<?php

namespace App\Listeners;

use App\Events\TestTimeExpired;
use App\Services\GradingService;

class HandleTestExpiry
{
    protected $gradingService;

    public function __construct(GradingService $gradingService)
    {
        $this->gradingService = $gradingService;
    }

    public function handle(TestTimeExpired $event)
    {
        $attempt = $event->attempt;
        
        if ($attempt->status === 'in_progress') {
            $attempt->update(['status' => 'timed_out']);
            $this->gradingService->updateAttemptScore($attempt);
        }
    }
}