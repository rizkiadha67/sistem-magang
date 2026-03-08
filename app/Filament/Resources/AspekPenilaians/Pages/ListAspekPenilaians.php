<?php

namespace App\Filament\Resources\AspekPenilaians\Pages;

use App\Filament\Resources\AspekPenilaians\AspekPenilaianResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAspekPenilaians extends ListRecords
{
    protected static string $resource = AspekPenilaianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
