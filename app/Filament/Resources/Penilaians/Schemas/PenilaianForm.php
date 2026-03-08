<?php

namespace App\Filament\Resources\Penilaians\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PenilaianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Section::make('Data Mahasiswa')
            ->schema([
                Select::make('mahasiswa_nim')
                ->label('Mahasiswa')
                ->relationship('mahasiswa', 'nim')
                ->searchable()
                ->preload()
                ->required(),
            ]),

            Section::make('Nilai')
            ->columns(['default' => 3])
            ->schema([
                TextInput::make('nilai_mitra')
                ->label('Nilai Mitra')
                ->numeric()
                ->minValue(0)
                ->maxValue(100)
                ->step(0.01)
                ->disabled(fn() => auth()->user()->hasRole('dosen_pembimbing')),
                TextInput::make('nilai_dosen')
                ->label('Nilai Dosen')
                ->numeric()
                ->minValue(0)
                ->maxValue(100)
                ->step(0.01)
                ->hidden(fn() => auth()->user()->hasRole('supervisor_mitra')),
                TextInput::make('nilai_akhir')
                ->label('Nilai Akhir')
                ->numeric()
                ->minValue(0)
                ->maxValue(100)
                ->step(0.01)
                ->hidden(fn() => auth()->user()->hasRole('supervisor_mitra'))
                ->helperText('Kalkulasi: (Nilai Mitra + Nilai Dosen) / 2'),
            ]),

            Section::make('Dokumen')
            ->schema([
                FileUpload::make('file_path')
                ->label('Berita Acara / Dokumen Pendukung')
                ->directory('penilaian/dokumen')
                ->acceptedFileTypes(['application/pdf'])
                ->maxSize(5120),
            ]),
        ]);
    }
}
