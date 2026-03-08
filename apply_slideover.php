<?php
$resourcesDir = 'c:\laragon\www\Magang\app\Filament\Resources';
$ite = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($resourcesDir));

foreach ($ite as $file) {
    if ($file->isFile() && strpos($file->getPathname(), 'Test') === false && strpos($file->getPathname(), '.php') !== false) {
        $content = file_get_contents($file->getPathname());
        $newContent = preg_replace('/(CreateAction|EditAction|ViewAction)::make\(\)/', '$1::make()->slideOver()', $content);
        if ($content !== $newContent) {
            file_put_contents($file->getPathname(), $newContent);
            echo "Updated " . $file->getFilename() . "\n";
        }
    }
}
