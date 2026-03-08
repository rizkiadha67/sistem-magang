<?php

namespace App\Filament\Resources\Lowongans\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class LowonganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Section::make('Informasi Lowongan')
            ->columns(['default' => 2])
            ->schema([
                Select::make('mitra_id')
                ->label('Mitra / Perusahaan')
                ->relationship('mitra', 'nama_perusahaan')
                ->searchable()
                ->preload()
                ->required(),
                TextInput::make('posisi')
                ->label('Posisi Lowongan')
                ->required(),
                Select::make('kategori')
                ->label('Kategori')
                ->options([
                    'magang' => 'Magang',
                    'kerja' => 'Kerja',
                ])
                ->default('magang')
                ->required(),
                Textarea::make('deskripsi')
                ->label('Deskripsi Pekerjaan')
                ->required()
                ->columnSpanFull(),
            ]),

            Section::make('Detail Lokasi & Kuota')
            ->columns(['default' => 3])
            ->schema([
                TextInput::make('kuota')
                ->label('Kuota')
                ->required()
                ->numeric()
                ->minValue(1),
                TextInput::make('lokasi')
                ->label('Lokasi')
                ->required(),
                Select::make('tipe_kerja')
                ->label('Tipe Kerja')
                ->options([
                    'WFO' => 'Work From Office (WFO)',
                    'WFH' => 'Work From Home (WFH)',
                    'Hybrid' => 'Hybrid',
                ])
                ->required(),
            ]),

            Section::make('Status')
            ->schema([
                Select::make('status')
                ->label('Status Lowongan')
                ->options([
                    'buka' => 'Buka',
                    'tutup' => 'Tutup',
                ])
                ->default('buka')
                ->required(),
            ]),
        ]);
    }
}
