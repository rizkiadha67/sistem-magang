<?php

namespace App\Filament\Resources\KandidatMahasiswas;

use App\Filament\Resources\KandidatMahasiswas\Pages\ListKandidatMahasiswas;
use App\Filament\Resources\KandidatMahasiswas\Tables\KandidatMahasiswasTable;
use App\Models\Mahasiswa;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class KandidatMahasiswaResource extends Resource
{
    protected static ?string $model = Mahasiswa::class;

    protected static ?string $slug = 'kandidat-mahasiswa';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'Data Master';

    protected static ?string $navigationLabel = 'Cari Kandidat';

    protected static ?string $modelLabel = 'Kandidat Mahasiswa';

    protected static ?string $pluralModelLabel = 'Kandidat Mahasiswa';

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('mitra');
    }

    public static function form(Schema $schema): Schema
    {
        // read-only: only view page will be used
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return KandidatMahasiswasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKandidatMahasiswas::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('is_validated', true);
    }
}
