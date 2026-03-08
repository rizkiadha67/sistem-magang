<?php
\ = 'c:\laragon\www\Magang\app\Filament\Resources';
\ = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(\));

\ = [
    'TextInput', 'Select', 'Textarea', 'DatePicker', 'FileUpload', 'Repeater', 'TagsInput', 'Toggle', 'ToggleButtons', 'Checkbox'
];

foreach (\ as \) {
    if (\->isFile() && strpos(\->getFilename(), 'Form.php') !== false) {
        \ = \->getPathname();
        \ = file_get_contents(\);
        \ = \;
        
        foreach (\ as \) {
            \ = str_replace("use Filament\Schemas\Components\\\;", "use Filament\Forms\Components\\\;", \);
        }
        
        if (\ !== \) {
            file_put_contents(\, \);
            echo "Fixed: \\n";
        }
    }
}
