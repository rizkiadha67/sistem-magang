<?php
$seeder = 'c:\laragon\www\Magang\database\seeders\DummyDataSeeder.php';
$content = file_get_contents($seeder);

// Replace field names
$content = str_replace("'mahasiswa_id'", "'mahasiswa_nim'", $content);

// Replace ->id with ->nim for $mahasiswas references
$content = preg_replace('/\$mahasiswas\[(.*?)\]->id/', '$mahasiswas[$1]->nim', $content);

file_put_contents($seeder, $content);
echo "Updated DummyDataSeeder.php\n";
