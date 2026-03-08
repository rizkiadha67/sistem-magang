<?php
$resourcesDir = 'c:\laragon\www\Magang\app\Filament\Resources';
$dir = new RecursiveDirectoryIterator($resourcesDir);
$ite = new RecursiveIteratorIterator($dir);

// 1. Update Resource.php (Remove 'create' and 'edit' routes)
$resourceFiles = new RegexIterator($ite, '/Resource\.php$/', RegexIterator::GET_MATCH);
foreach ($resourceFiles as $file) {
    if (strpos($file[0], 'Test') !== false)
        continue;
    $content = file_get_contents($file[0]);
    $newContent = preg_replace("/'create'\s*=>.*?,\s*/", "", $content);
    $newContent = preg_replace("/'edit'\s*=>.*?,\s*/", "", $newContent);
    if ($content !== $newContent) {
        file_put_contents($file[0], $newContent);
        echo "Updated {$file[0]}\n";
    }
}

// 2. Update ListPages (Add ->slideOver() to CreateAction)
$ite2 = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($resourcesDir));
$listFiles = new RegexIterator($ite2, '/List[a-zA-Z]+\.php$/', RegexIterator::GET_MATCH);
foreach ($listFiles as $file) {
    if (strpos($file[0], 'Test') !== false)
        continue;
    $content = file_get_contents($file[0]);
    $newContent = preg_replace("/Actions\\\\CreateAction::make\(\)/", "Actions\CreateAction::make()->slideOver()", $content);
    if ($content !== $newContent) {
        file_put_contents($file[0], $newContent);
        echo "Updated {$file[0]}\n";
    }
}

// 3. Update Tables (Add ->slideOver() to EditAction and ViewAction)
$ite3 = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($resourcesDir));
$tableFiles = new RegexIterator($ite3, '/Table\.php$/', RegexIterator::GET_MATCH);
foreach ($tableFiles as $file) {
    if (strpos($file[0], 'Test') !== false)
        continue;
    $content = file_get_contents($file[0]);
    $newContent = preg_replace("/Tables\\\\Actions\\\\EditAction::make\(\)/", "Tables\Actions\EditAction::make()->slideOver()", $content);
    $newContent = preg_replace("/Tables\\\\Actions\\\\ViewAction::make\(\)/", "Tables\Actions\ViewAction::make()->slideOver()", $newContent);
    if ($content !== $newContent) {
        file_put_contents($file[0], $newContent);
        echo "Updated {$file[0]}\n";
    }
}
