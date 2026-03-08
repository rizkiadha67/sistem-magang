<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$resources = [
    'Bimbingans\BimbinganResource',
    'Lamarans\LamaranResource',
    'Logbooks\LogbookResource',
    'Lowongans\LowonganResource',
    'Mitras\MitraResource',
    'Mahasiswas\MahasiswaResource',
    'Penilaians\PenilaianResource',
    'Users\UserResource'
];

foreach ($resources as $r) {
    $class = 'App\Filament\Resources\\' . $r;
    $s = \Filament\Schemas\Schema::make(null);
    $class::form($s);
    echo $r . " OK\n";
}
