<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$data = [
    'title' => 'Imported questionnaire',
    'time_limit_minutes' => 30,
    'status' => 'published',
    'available_from' => '',
    'available_until' => '2026-06-09 14:19:00',
    'passing_score' => 0,
    'allowed_attempts' => 1,
];

// Normalize empty strings to null as Laravel's middleware does
foreach ($data as $key => $val) {
    if ($val === '') {
        $data[$key] = null;
    }
}

$validator = \Illuminate\Support\Facades\Validator::make($data, [
    'title' => 'required|string|max:255',
    'time_limit_minutes' => 'required|integer|min:1',
    'available_from' => 'nullable|date',
    'available_until' => 'nullable|date|after_or_equal:available_from',
    'status' => 'required|in:draft,published',
    'passing_score' => 'nullable|numeric|min:0',
    'allowed_attempts' => 'nullable|integer|min:1',
]);

if ($validator->fails()) {
    print_r($validator->errors()->toArray());
} else {
    echo "Validation passed!\n";
}
