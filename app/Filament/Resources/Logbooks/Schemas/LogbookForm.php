<?php

namespace App\Filament\Resources\Logbooks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class LogbookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Section::make('Data Logbook')
            ->columns(['default' => 2])
            ->schema([
                Select::make('mahasiswa_nim')
                ->label('Mahasiswa')
                ->relationship('mahasiswa', 'nim')
                ->searchable()
                ->preload()
                ->disabled(fn() => auth()->user()->hasAnyRole(['supervisor_mitra', 'dosen_pembimbing', 'mahasiswa']))
                ->required(),
                DatePicker::make('tanggal')
                ->label('Tanggal')
                ->disabled(fn() => auth()->user()->hasAnyRole(['supervisor_mitra', 'dosen_pembimbing']))
                ->required(),
                Textarea::make('aktivitas')
                ->label('Aktivitas / Kegiatan')
                ->required()
                ->disabled(fn() => auth()->user()->hasAnyRole(['supervisor_mitra', 'dosen_pembimbing']))
                ->columnSpanFull(),
            ]),

            Section::make('Bukti & Status')
            ->columns(['default' => 2])
            ->schema([
                FileUpload::make('bukti_path')
                ->label('Bukti Kegiatan')
                ->directory('logbook/bukti')
                ->acceptedFileTypes(['image/*', 'application/pdf'])
                ->disabled(fn() => auth()->user()->hasAnyRole(['supervisor_mitra', 'dosen_pembimbing']))
                ->maxSize(5120),
                Select::make('status')
                ->label('Status Validasi')
                ->options([
                    'pending' => 'Pending',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                ])
                ->default('pending')
                ->disabled(fn() => auth()->user()->hasRole('mahasiswa'))
                ->required(),
                Textarea::make('komentar_supervisor')
                ->label('Komentar Supervisor (Opsional)')
                ->disabled(fn() => auth()->user()->hasAnyRole(['mahasiswa', 'dosen_pembimbing']))
                ->columnSpanFull(),
            ]),
        ]);
    }
}
