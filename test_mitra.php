<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$mitra = App\Models\Mitra::first();
if (!$mitra) {
    echo "No Mitra found.\n";
    exit;
}

$user = App\Models\User::firstOrCreate(
['email' => 'admin@mitra.com'],
[
    'name' => 'Admin Mitra Test',
    'password' => bcrypt('password'),
    'mitra_id' => $mitra->id
]
);

$user->syncRoles(['mitra']);

if (!$mitra->user_id) {
    $mitra->user_id = $user->id;
    $mitra->save();
}

echo "Mitra account created successfully.\n";
echo "Email: admin@mitra.com\n";
echo "Password: password\n";
