<?php
$modelsDir = 'c:\laragon\www\Magang\app\Models';

// 1. Update Mahasiswa Model
$mhsModel = $modelsDir . '\Mahasiswa.php';
$content = file_get_contents($mhsModel);
if (strpos($content, '$primaryKey') === false) {
    $replacement = "\n    protected \$primaryKey = 'nim';\n    public \$incrementing = false;\n    protected \$keyType = 'string';\n";
    $content = preg_replace('/class Mahasiswa extends Model\s*\{/', "$0$replacement", $content);
    file_put_contents($mhsModel, $content);
    echo "Updated Mahasiswa.php\n";
}

// 2. Update Related Models
$relatedModels = ['Lamaran.php', 'Bimbingan.php', 'Logbook.php', 'Penilaian.php'];
foreach ($relatedModels as $model) {
    $file = $modelsDir . '\\' . $model;
    if (file_exists($file)) {
        $content = file_get_contents($file);

        // Update $fillable array: mahasiswa_id -> mahasiswa_nim
        $content = str_replace("'mahasiswa_id'", "'mahasiswa_nim'", $content);

        // Update belongsTo relation
        // Searching for any belongsTo(Mahasiswa::class) -> belongsTo(Mahasiswa::class, 'mahasiswa_nim', 'nim')
        $content = preg_replace('/belongsTo\(Mahasiswa::class\)/', "belongsTo(Mahasiswa::class, 'mahasiswa_nim', 'nim')", $content);

        file_put_contents($file, $content);
        echo "Updated $model\n";
    }
}
