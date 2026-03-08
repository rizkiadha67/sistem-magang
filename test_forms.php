<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "Rendering MahasiswaForm:\n";
    $schema1 = \Filament\Schemas\Schema::make([]);
    $res1 = \App\Filament\Resources\Mahasiswas\Schemas\MahasiswaForm::configure($schema1);
    echo "OK!\n\n";

    echo "Rendering LowonganForm:\n";
    $schema2 = \Filament\Schemas\Schema::make([]);
    $res2 = \App\Filament\Resources\Lowongans\Schemas\LowonganForm::configure($schema2);
    echo "OK!\n\n";

}
catch (\Throwable $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
