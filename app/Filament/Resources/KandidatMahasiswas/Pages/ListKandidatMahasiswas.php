<?php

namespace App\Filament\Resources\KandidatMahasiswas\Pages;

use App\Filament\Resources\KandidatMahasiswas\KandidatMahasiswaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKandidatMahasiswas extends ListRecords
{
    protected static string $resource = KandidatMahasiswaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
