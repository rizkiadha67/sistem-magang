<?php

namespace App\Filament\Resources\SupervisorMitras\Pages;

use App\Filament\Resources\SupervisorMitras\SupervisorMitraResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSupervisorMitra extends EditRecord
{
    protected static string $resource = SupervisorMitraResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
