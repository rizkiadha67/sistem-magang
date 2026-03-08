<?php

namespace App\Filament\Resources\KandidatMahasiswas\Pages;

use App\Filament\Resources\KandidatMahasiswas\KandidatMahasiswaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKandidatMahasiswa extends EditRecord
{
    protected static string $resource = KandidatMahasiswaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
