protected function schedule(Schedule $schedule)
{
    $schedule->call(function () {
        $expiredAttempts = Attempt::where('status', 'in_progress')
            ->whereHas('questionnaire', function ($query) {
                $query->whereRaw('TIMESTAMPDIFF(SECOND, attempts.started_at, NOW()) > questionnaires.time_limit_minutes * 60');
            })
            ->get();
        
        foreach ($expiredAttempts as $attempt) {
            event(new TestTimeExpired($attempt));
        }
    })->everyMinute();
}