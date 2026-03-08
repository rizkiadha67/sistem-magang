<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class LearningPlanBoard extends Page
{
    protected static string|\UnitEnum|null $navigationGroup = 'Activity Enrichment';
    protected static ?string $title = 'Learning Plan Board';
    protected static ?int $navigationSort = 1;
    protected string $view = 'filament.pages.learning-plan-board';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole(['admin_kampus', 'admin_prodi']);
    }
}
