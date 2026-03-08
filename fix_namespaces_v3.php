<?php
$dir = 'c:\laragon\www\Magang\app\Filament\Resources';
$ite = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));

$formComponents = [
    'TextInput', 'Select', 'Textarea', 'DatePicker', 'FileUpload', 'Repeater', 'TagsInput', 'Toggle', 'ToggleButtons', 'Checkbox'
];

foreach ($ite as $file) {
    if ($file->isFile() && strpos($file->getFilename(), 'Form.php') !== false) {
        $path = $file->getPathname();
        $content = file_get_contents($path);
        $original = $content;

        foreach ($formComponents as $cmp) {
            $content = str_replace("use Filament\\Schemas\\Components\\$cmp;", "use Filament\\Forms\\Components\\$cmp;", $content);
        }

        if ($original !== $content) {
            file_put_contents($path, $content);
            echo "Fixed: $path\n";
        }
    }
}
