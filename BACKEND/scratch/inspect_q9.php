<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$q = \App\Models\Questionnaire::find(9);
if ($q) {
    print_r($q->toArray());
} else {
    echo "Questionnaire 9 not found\n";
}
