<?php

namespace App\Filament\Resources\Logbooks;

use App\Filament\Resources\Logbooks\Pages\CreateLogbook;
use App\Filament\Resources\Logbooks\Pages\EditLogbook;
use App\Filament\Resources\Logbooks\Pages\ListLogbooks;
use App\Filament\Resources\Logbooks\Schemas\LogbookForm;
use App\Filament\Resources\Logbooks\Tables\LogbooksTable;
use App\Models\Logbook;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LogbookResource extends Resource
{
    protected static ?string $model = Logbook::class;
    protected static ?string $slug = 'logbook';


    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $recordTitleAttribute = 'tanggal';

    protected static string|\UnitEnum|null $navigationGroup = 'Aktivitas Magang';

    protected static ?string $navigationLabel = 'Aktivitas Logbook';

    protected static ?string $modelLabel = 'Logbook';
    protected static ?int $navigationSort = 2;
    protected static ?string $pluralModelLabel = 'Aktivitas Logbook';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole(['supervisor_mitra', 'dosen_pembimbing', 'admin_kampus', 'admin_prodi']);
    }

    public static function form(Schema $schema): Schema
    {
        return LogbookForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LogbooksTable::configure($table);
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
            'index' => Pages\ListLogbooks::route('/'),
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

        if ($user->hasRole('mahasiswa')) {
            return $query->whereHas('mahasiswa', function ($mhsQuery) use ($user) {
                $mhsQuery->where('user_id', $user->id);
            });
        }

        return $query;
    }
}
