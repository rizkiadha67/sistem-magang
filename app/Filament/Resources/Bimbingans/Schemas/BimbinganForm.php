<?php

namespace App\Filament\Resources\Bimbingans\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class BimbinganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Section::make('Data Bimbingan')
            ->columns(['default' => 2])
            ->schema([
                Select::make('mahasiswa_nim')
                ->label('Mahasiswa')
                ->relationship('mahasiswa', 'nim')
                ->searchable()
                ->preload()
                ->disabled(fn() => auth()->user()->hasAnyRole(['mitra', 'dosen_pembimbing', 'mahasiswa']))
                ->required(),
                Select::make('dosen_id')
                ->label('Dosen Pembimbing')
                ->relationship('dosen', 'name')
                ->searchable()
                ->preload()
                ->disabled(fn() => auth()->user()->hasAnyRole(['mitra', 'dosen_pembimbing', 'mahasiswa']))
                ->required(),
                Select::make('supervisor_id')
                ->label('Supervisor Lapangan')
                ->relationship('supervisor', 'name', function ($query) {
            $user = auth()->user();
            if ($user->hasRole('mitra')) {
                return $query->whereHas('roles', fn($q) => $q->where('name', 'supervisor_mitra'))
                        ->where('mitra_id', $user->mitra->id);
            }
            return $query->whereHas('roles', fn($q) => $q->where('name', 'supervisor_mitra'));
        })
                ->searchable()
                ->preload()
                ->disabled(fn() => auth()->user()->hasAnyRole(['mitra', 'dosen_pembimbing', 'mahasiswa'])),
                Select::make('status')
                ->label('Status Bimbingan')
                ->options([
                    'aktif' => 'Aktif',
                    'selesai' => 'Selesai',
                ])
                ->default('aktif')
                ->disabled(fn() => auth()->user()->hasAnyRole(['mitra', 'dosen_pembimbing', 'mahasiswa']))
                ->required(),
            ]),
        ]);
    }
}
