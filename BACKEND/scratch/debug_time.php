<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Questionnaire;

$q = Questionnaire::find(8);
if ($q) {
    echo json_encode($q->toArray(), JSON_PRETTY_PRINT) . "\n";
} else {
    echo "Questionnaire 8 not found\n";
}
