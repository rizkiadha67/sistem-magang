<?php
$resourcesDir = 'c:\laragon\www\Magang\app\Filament\Resources';
$ite = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($resourcesDir));

foreach ($ite as $file) {
    if ($file->isFile() && strpos($file->getPathname(), 'Test') === false && strpos($file->getFilename(), '.php') !== false) {
        $path = $file->getPathname();
        $content = file_get_contents($path);
        $original = $content;

        // Form & Table definitions
        $content = str_replace("'mahasiswa_id'", "'mahasiswa_nim'", $content);

        if ($original !== $content) {
            file_put_contents($path, $content);
            echo "Updated Filament references in " . $file->getFilename() . "\n";
        }
    }
}
