<?php

namespace App\Filament\Resources\AspekPenilaians\Pages;

use App\Filament\Resources\AspekPenilaians\AspekPenilaianResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAspekPenilaian extends EditRecord
{
    protected static string $resource = AspekPenilaianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
