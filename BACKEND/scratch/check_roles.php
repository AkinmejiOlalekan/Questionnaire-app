<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$roles = \App\Models\Role::all();
foreach ($roles as $role) {
    echo "ID: {$role->id}, Name: {$role->name}, Slug: {$role->slug}\n";
}
