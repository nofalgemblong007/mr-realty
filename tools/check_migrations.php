<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$migrations = DB::select('SELECT * FROM migrations ORDER BY id');
foreach ($migrations as $m) {
    echo $m->id . ' - ' . $m->migration . ' - ' . $m->batch . "\n";
}