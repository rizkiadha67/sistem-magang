<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Base path: " . base_path('server.php') . "\n";
echo "File exists: " . (file_exists(base_path('server.php')) ? 'yes' : 'no') . "\n";
echo "Current directory: " . getcwd() . "\n";
