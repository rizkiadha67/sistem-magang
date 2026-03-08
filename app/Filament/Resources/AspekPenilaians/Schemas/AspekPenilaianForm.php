<?php

namespace App\Filament\Resources\AspekPenilaians\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AspekPenilaianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('tipe_penilai')
                    ->options(['mitra' => 'Mitra', 'dosen' => 'Dosen'])
                    ->default('mitra')
                    ->required(),
                TextInput::make('nama_aspek')
                    ->required(),
                Textarea::make('deskripsi')
                    ->columnSpanFull(),
                TextInput::make('bobot')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
