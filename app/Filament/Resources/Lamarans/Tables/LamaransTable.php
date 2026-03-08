<?php

namespace App\Filament\Resources\Lamarans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Actions\Action;
use App\Models\Lamaran;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LamaransTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('mahasiswa.nim')
            ->label('NIM')
            ->searchable()
            ->sortable(),
            TextColumn::make('mahasiswa.user.name')
            ->label('Nama Mahasiswa')
            ->searchable(),
            TextColumn::make('lowongan.posisi')
            ->label('Posisi')
            ->searchable(),
            TextColumn::make('lowongan.mitra.nama_perusahaan')
            ->label('Perusahaan')
            ->searchable(),
            TextColumn::make('status')
            ->label('Status')
            ->badge()
            ->color(fn(string $state): string => match ($state) {
            'pending' => 'warning',
            'diterima' => 'success',
            'ditolak' => 'danger',
        })
            ->formatStateUsing(fn(string $state): string => ucfirst($state)),
            TextColumn::make('created_at')
            ->label('Tanggal Lamar')
            ->dateTime('d M Y')
            ->sortable(),
        ])
            ->filters([
            //
        ])
            ->recordActions([
            EditAction::make()->slideOver(),
            Action::make('cetak_surat')
            ->label('Cetak Pengantar')
            ->icon('heroicon-o-printer')
            ->color('success')
            ->url(fn(Lamaran $record) => route('surat.pengantar', $record))
            ->openUrlInNewTab()
            ->visible(fn(Lamaran $record) => $record->status === 'diterima' && auth()->user()->hasAnyRole(['admin_kampus', 'admin_prodi'])),
        ])
            ->toolbarActions([
            BulkActionGroup::make([
                DeleteBulkAction::make(),
            ]),
        ]);
    }
}
