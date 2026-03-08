<?php

namespace App\Filament\Resources\SupervisorMitras\Pages;

use App\Filament\Resources\SupervisorMitras\SupervisorMitraResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSupervisorMitras extends ListRecords
{
    protected static string $resource = SupervisorMitraResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
