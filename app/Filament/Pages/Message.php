<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Message extends Page
{
    protected static string|\UnitEnum|null $navigationGroup = 'Activity Enrichment';
    protected static ?string $title = 'Message';
    protected static ?int $navigationSort = 6;
    protected string $view = 'filament.pages.message';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole(['admin_kampus', 'admin_prodi']);
    }
}
