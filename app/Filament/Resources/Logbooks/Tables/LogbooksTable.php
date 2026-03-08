<?php

namespace App\Filament\Resources\Logbooks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LogbooksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('mahasiswa.user.name')
            ->label('Mahasiswa')
            ->searchable()
            ->sortable(),
            TextColumn::make('tanggal')
            ->date()
            ->sortable(),
            TextColumn::make('aktivitas')
            ->limit(50)
            ->searchable(),
            TextColumn::make('status')
            ->badge()
            ->color(fn(string $state): string => match ($state) {
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
            default => 'gray',
        }),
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
