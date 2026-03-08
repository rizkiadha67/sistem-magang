<?php

namespace App\Filament\Resources\WebSettings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WebSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('group')
            ->label('Halaman')
            ->badge()
            ->color(fn(string $state): string => match ($state) {
            'General' => 'gray',
            'Beranda' => 'info',
            'Layanan' => 'success',
            'Tentang' => 'warning',
            'Kontak' => 'danger',
            default => 'gray',
        })
            ->sortable(),
            TextColumn::make('section')
            ->label('Bagian/Section')
            ->badge()
            ->color('gray')
            ->sortable(),
            TextColumn::make('label')
            ->label('Pengaturan')
            ->searchable()
            ->sortable(),
            TextColumn::make('value')
            ->label('Konten')
            ->limit(60)
            ->placeholder('Belum diatur')
            ->wrap(),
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
