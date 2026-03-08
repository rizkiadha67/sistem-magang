<?php
$migrationsDir = 'c:\laragon\www\Magang\database\migrations';

// Update Mahasiswas migration
$mhsMigration = glob($migrationsDir . '/*_create_mahasiswas_table.php')[0];
$content = file_get_contents($mhsMigration);
$content = preg_replace('/\$table->id\(\);\s*/', '', $content);
$content = preg_replace('/\$table->string\(\'nim\'\)->unique\(\);/', '$table->string(\'nim\')->primary();', $content);
file_put_contents($mhsMigration, $content);
echo "Updated $mhsMigration\n";

// Update related tables
$relatedTables = ['lamarans', 'bimbingans', 'logbooks', 'penilaians'];
foreach ($relatedTables as $table) {
    $file = glob($migrationsDir . '/*_create_' . $table . '_table.php')[0];
    $content = file_get_contents($file);

    $oldLine = "\$table->foreignId('mahasiswa_id')->constrained()->onDelete('cascade');";
    $newLine = "\$table->string('mahasiswa_nim');\n            \$table->foreign('mahasiswa_nim')->references('nim')->on('mahasiswas')->onDelete('cascade');";

    $content = str_replace($oldLine, $newLine, $content);
    file_put_contents($file, $content);
    echo "Updated $file\n";
}
