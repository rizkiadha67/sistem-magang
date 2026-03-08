<?php

namespace App\Filament\Resources\Lamarans\Pages;

use App\Filament\Resources\Lamarans\LamaranResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLamarans extends ListRecords
{
    protected static string $resource = LamaranResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->slideOver(),
        ];
    }
}
