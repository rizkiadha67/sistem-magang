<?php
$resourcesDir = 'c:\laragon\www\Magang\app\Filament\Resources';
$dir = new RecursiveDirectoryIterator($resourcesDir);
$ite = new RecursiveIteratorIterator($dir);

$resourceFiles = new RegexIterator($ite, '/Resource\.php$/', RegexIterator::GET_MATCH);
foreach ($resourceFiles as $file) {
    if (strpos($file[0], 'Test') !== false)
        continue;
    $content = file_get_contents($file[0]);

    preg_match("/class ([A-Z][a-zA-Z]+)Resource/", $content, $matches);
    if (!isset($matches[1]))
        continue;

    $name = $matches[1];
    $plural = $name . 's';
    if ($name === 'Bimbingan')
        $plural = 'Bimbingans';
    if ($name === 'Lamaran')
        $plural = 'Lamarans';
    if ($name === 'Logbook')
        $plural = 'Logbooks';
    if ($name === 'Lowongan')
        $plural = 'Lowongans';
    if ($name === 'Mahasiswa')
        $plural = 'Mahasiswas';
    if ($name === 'Mitra')
        $plural = 'Mitras';
    if ($name === 'Penilaian')
        $plural = 'Penilaians';
    if ($name === 'User')
        $plural = 'Users';

    // Replace EVERYTHING inside getPages()
    $newContent = preg_replace(
        "/public static function getPages\(\): array\s*\{.*?\}/s",
        "public static function getPages(): array\n    {\n        return [\n            'index' => Pages\List{$plural}::route('/'),\n        ];\n    }",
        $content
    );

    file_put_contents($file[0], $newContent);
    echo "Fixed {$file[0]}\n";
}
