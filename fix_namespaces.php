<?php
$dir = new RecursiveDirectoryIterator('c:\laragon\www\Magang\app\Filament\Resources');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/Form\.php$/', RegexIterator::GET_MATCH);

$formComponents = [
    'TextInput', 'Select', 'Textarea', 'DatePicker', 'FileUpload', 'Repeater', 'TagsInput', 'Toggle'
];

foreach ($files as $fileInfo) {
    $path = $fileInfo[0];
    $content = file_get_contents($path);
    $original = $content;

    foreach ($formComponents as $cmp) {
        $content = str_replace("use Filament\\Schemas\\Components\\{$cmp};", "use Filament\\Forms\\Components\\{$cmp};", $content);
    }

    if ($original !== $content) {
        file_put_contents($path, $content);
        echo "Updated $path\n";
    }
}
