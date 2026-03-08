<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class FinalReport extends Page
{
    protected static string|\UnitEnum|null $navigationGroup = 'Activity Enrichment';
    protected static ?string $title = 'Final Report';
    protected static ?int $navigationSort = 5;
    protected string $view = 'filament.pages.final-report';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole(['admin_kampus', 'admin_prodi']);
    }
}
