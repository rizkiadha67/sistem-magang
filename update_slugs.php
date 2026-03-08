<?php
$resourcesDir = 'c:\laragon\www\Magang\app\Filament\Resources';
$ite = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($resourcesDir));

foreach ($ite as $file) {
    if (strpos($file->getFilename(), 'Resource.php') !== false && strpos($file->getPathname(), 'Test') === false) {
        $content = file_get_contents($file->getPathname());

        preg_match("/class ([A-Z][a-zA-Z]+)Resource/", $content, $matches);
        if (isset($matches[1])) {
            $name = $matches[1];

            // Add $slug property if doesn't exist
            if (strpos($content, 'protected static ?string $slug') === false) {
                // Insert after protected static ?string $model
                $slug = strtolower($name);
                $replacement = "\n    protected static ?string \$slug = '$slug';\n";
                $content = preg_replace("/protected static \?string \\\$model = .*?;/s", "$0$replacement", $content);

                file_put_contents($file->getPathname(), $content);
                echo "Added slug to $name\n";
            }
        }
    }
}
