<?php

namespace App\Filament\Resources\KandidatMahasiswas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KandidatMahasiswasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('user.name')
            ->label('Nama Mahasiswa')
            ->searchable()
            ->sortable(),
            TextColumn::make('nim')
            ->label('NIM')
            ->searchable(),
            TextColumn::make('prodi')
            ->label('Program Studi')
            ->searchable()
            ->sortable(),
            TextColumn::make('semester')
            ->label('Semester')
            ->sortable(),
            TextColumn::make('ipk')
            ->label('IPK')
            ->sortable(),
        ])
            ->filters([
            //
        ])
            ->recordActions([
            // read-only: no edit
        ])
            ->toolbarActions([
            BulkActionGroup::make([]),
        ]);
    }
}
