<?php

namespace App\Filament\Resources\Penilaians\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PenilaiansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('mahasiswa.user.name')
            ->label('Mahasiswa')
            ->searchable()
            ->sortable(),
            TextColumn::make('nilai_mitra')
            ->numeric()
            ->sortable(),
            TextColumn::make('nilai_dosen')
            ->numeric()
            ->sortable(),
            TextColumn::make('nilai_akhir')
            ->numeric()
            ->sortable(),
        ])
            ->filters([
            //
        ])
            ->recordActions([
            EditAction::make()->slideOver(),
        ])
            ->toolbarActions([
            BulkActionGroup::make([
                DeleteBulkAction::make(),
            ]),
        ]);
    }
}
