<?php

use Illuminate\Support\Facades\DB;
use App\Models\User;
use Spatie\Permission\Models\Role;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Creating test Supervisor...\n";

// Get a Mitra
$mitra = \App\Models\Mitra::first();

if (!$mitra) {
    echo "No Mitra found. Cannot create supervisor.\n";
    exit;
}

$supervisor = User::updateOrCreate(
['email' => 'supervisor@' . preg_replace('/[^a-zA-Z0-9]+/', '', strtolower($mitra->nama_perusahaan)) . '.com'],
[
    'name' => 'Supervisor ' . $mitra->nama_pic,
    'password' => bcrypt('password'),
    'mitra_id' => $mitra->id,
]
);

$role = Role::firstOrCreate(['name' => 'supervisor_mitra']);
$supervisor->assignRole($role);

echo "Created Supervisor: {$supervisor->email} (Password: password)\n";

// Assign this supervisor to a bimbingan
$bimbingan = \App\Models\Bimbingan::first();
if ($bimbingan) {
    $bimbingan->supervisor_id = $supervisor->id;
    $bimbingan->save();
    echo "Assigned supervisor to Bimbingan ID: {$bimbingan->id} (Mahasiswa: {$bimbingan->mahasiswa_nim})\n";
}
else {
    echo "No Bimbingan found to assign.\n";
}
