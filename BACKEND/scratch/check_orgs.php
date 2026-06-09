<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$orgs = \App\Models\Organization::all();
foreach ($orgs as $org) {
    echo "ID: {$org->id}, Name: {$org->name}, Slug: {$org->slug}\n";
}
