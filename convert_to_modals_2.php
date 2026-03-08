<?php
$resourcesDir = 'c:\laragon\www\Magang\app\Filament\Resources';
$dir = new RecursiveDirectoryIterator($resourcesDir);
$ite = new RecursiveIteratorIterator($dir);

// Update Resource.php
$resourceFiles = new RegexIterator($ite, '/Resource\.php$/', RegexIterator::GET_MATCH);
foreach ($resourceFiles as $file) {
    if (strpos($file[0], 'Test') !== false)
        continue;
    $content = file_get_contents($file[0]);

    // We want to just return ['index' => Pages\List...::route('/')]
    // Let's find the class name
    preg_match("/class ([A-Z][a-zA-Z]+)Resource/", $content, $matches);
    if (isset($matches[1])) {
        $name = $matches[1];
        $plural = $name . 's'; // simple pluralization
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

        // Let's replace the whole getPages block
        $oldMethod = "/public static function getPages\(\): array\s*\{\s*return \[\s*'index' => .*?,\s*'create' => .*?,\s*'edit' => .*?,\s*\];\s*\}/s";
        $newMethod = "public static function getPages(): array\n    {\n        return [\n            'index' => Pages\List{$plural}::route('/'),\n        ];\n    }";

        $newContent = preg_replace($oldMethod, $newMethod, $content);

        if ($content !== $newContent) {
            file_put_contents($file[0], $newContent);
            echo "Updated {$file[0]}\n";
        }
    }
}
