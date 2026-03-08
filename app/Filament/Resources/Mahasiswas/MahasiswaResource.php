<?php

namespace App\Filament\Resources\Mahasiswas;

use App\Filament\Resources\Mahasiswas\Pages\CreateMahasiswa;
use App\Filament\Resources\Mahasiswas\Pages\EditMahasiswa;
use App\Filament\Resources\Mahasiswas\Pages\ListMahasiswas;
use App\Filament\Resources\Mahasiswas\Schemas\MahasiswaForm;
use App\Filament\Resources\Mahasiswas\Tables\MahasiswasTable;
use App\Models\Mahasiswa;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MahasiswaResource extends Resource
{
    protected static ?string $model = Mahasiswa::class;
    protected static ?string $slug = 'mahasiswa';


    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $recordTitleAttribute = 'nim';

    protected static string|\UnitEnum|null $navigationGroup = 'Aktivitas Magang';

    protected static ?string $navigationLabel = 'Data Mahasiswa';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'Mahasiswa';
    protected static ?string $pluralModelLabel = 'Data Mahasiswa';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole(['admin_kampus', 'admin_prodi', 'mahasiswa']);
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasAnyRole(['admin_kampus', 'admin_prodi', 'mahasiswa']);
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->hasAnyRole(['admin_kampus', 'admin_prodi', 'mahasiswa']);
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()->hasAnyRole(['admin_kampus', 'admin_prodi']);
    }

    public static function form(Schema $schema): Schema
    {
        return MahasiswaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MahasiswasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMahasiswas::route('/'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user->hasRole('admin_kampus') || $user->hasRole('admin_prodi')) {
            return $query;
        }

        if ($user->hasRole('supervisor_mitra')) {
            return $query->whereHas('bimbingan_latest', function ($bimbinganQuery) use ($user) {
                $bimbinganQuery->where('supervisor_id', $user->id);
            });
        }

        if ($user->hasRole('dosen_pembimbing')) {
            return $query->whereHas('bimbingan_latest', function ($bimbinganQuery) use ($user) {
                $bimbinganQuery->where('dosen_id', $user->id);
            });
        }

        if ($user->hasRole('mahasiswa')) {
            return $query->where('user_id', $user->id);
        }

        return $query;
    }
}
