<?php

namespace App\Filament\Resources\Lamarans\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class LamaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Section::make('Data Lamaran')
            ->columns(['default' => 2])
            ->schema([
                Select::make('mahasiswa_nim')
                ->label('Mahasiswa')
                ->relationship('mahasiswa', 'nim')
                ->searchable()
                ->preload()
                ->disabled(fn() => auth()->user()->hasRole('mitra'))
                ->required(),
                Select::make('lowongan_id')
                ->label('Lowongan Magang')
                ->relationship('lowongan', 'posisi')
                ->searchable()
                ->preload()
                ->disabled(fn() => auth()->user()->hasRole('mitra'))
                ->required(),
                Select::make('status')
                ->label('Status Lamaran')
                ->options([
                    'pending' => 'Pending',
                    'diterima' => 'Diterima',
                    'ditolak' => 'Ditolak',
                ])
                ->default('pending')
                ->required(),
            ]),
        ]);
    }
}
