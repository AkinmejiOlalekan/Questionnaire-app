<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Questionnaire;
use Illuminate\Support\Facades\DB;

echo "--- Users & Roles ---\n";
foreach (User::with('role')->get() as $u) {
    echo "ID: {$u->id}, Name: {$u->first_name} {$u->last_name}, Email: {$u->email}, Role: " . ($u->role->slug ?? 'none') . "\n";
}

echo "\n--- All Questionnaires ---\n";
foreach (Questionnaire::get() as $q) {
    echo "ID: {$q->id}, Title: {$q->title}, Status: {$q->status}\n";
}

echo "\n--- Assignments ---\n";
foreach (DB::table('questionnaire_assignments')->get() as $a) {
    echo "ID: {$a->id}, Q_ID: {$a->questionnaire_id}, User_ID: {$a->user_id}, Due: {$a->due_date}\n";
}

echo "\n--- Running student dashboard query for User ID = 3 ---\n";
$user = User::find(3);
if ($user) {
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
        ->get();

    echo "Found count: " . $questionnaires->count() . "\n";
    foreach ($questionnaires as $q) {
        echo "Found Q ID: {$q->id}, Title: {$q->title}, Due: " . ($q->assignments->first()->due_date ?? 'none') . "\n";
    }
} else {
    echo "User 3 not found!\n";
}
