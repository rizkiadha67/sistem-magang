<?php

namespace App\Filament\Resources\Penilaians;

use App\Filament\Resources\Penilaians\Pages\CreatePenilaian;
use App\Filament\Resources\Penilaians\Pages\EditPenilaian;
use App\Filament\Resources\Penilaians\Pages\ListPenilaians;
use App\Filament\Resources\Penilaians\Schemas\PenilaianForm;
use App\Filament\Resources\Penilaians\Tables\PenilaiansTable;
use App\Models\Penilaian;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PenilaianResource extends Resource
{
    protected static ?string $model = Penilaian::class;
    protected static ?string $slug = 'penilaian';


    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $recordTitleAttribute = 'id';

    protected static string|\UnitEnum|null $navigationGroup = 'Aktivitas Magang';

    protected static ?string $navigationLabel = 'Data Penilaian';

    protected static ?string $modelLabel = 'Penilaian';
    protected static ?int $navigationSort = 4;
    protected static ?string $pluralModelLabel = 'Data Penilaian';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole(['supervisor_mitra', 'dosen_pembimbing', 'admin_kampus', 'admin_prodi']);
    }

    public static function form(Schema $schema): Schema
    {
        return PenilaianForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PenilaiansTable::configure($table);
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
            'index' => Pages\ListPenilaians::route('/'),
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
            return $query->whereHas('mahasiswa.bimbingan_latest', function ($bimbinganQuery) use ($user) {
                $bimbinganQuery->where('supervisor_id', $user->id);
            });
        }

        if ($user->hasRole('dosen_pembimbing')) {
            return $query->whereHas('mahasiswa.bimbingan_latest', function ($bimbinganQuery) use ($user) {
                $bimbinganQuery->where('dosen_id', $user->id);
            });
        }

        return $query;
    }
}
