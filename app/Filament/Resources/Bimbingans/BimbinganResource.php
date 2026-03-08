<?php

namespace App\Filament\Resources\Bimbingans;

use App\Filament\Resources\Bimbingans\Pages\CreateBimbingan;
use App\Filament\Resources\Bimbingans\Pages\EditBimbingan;
use App\Filament\Resources\Bimbingans\Pages\ListBimbingans;
use App\Filament\Resources\Bimbingans\Schemas\BimbinganForm;
use App\Filament\Resources\Bimbingans\Tables\BimbingansTable;
use App\Models\Bimbingan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BimbinganResource extends Resource
{
    protected static ?string $model = Bimbingan::class;
    protected static ?string $slug = 'bimbingan';


    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $recordTitleAttribute = 'id';

    protected static string|\UnitEnum|null $navigationGroup = 'Pembimbingan';

    protected static ?string $navigationLabel = 'Data Bimbingan';

    protected static ?string $modelLabel = 'Bimbingan';
    protected static ?string $pluralModelLabel = 'Data Bimbingan';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole(['admin_kampus', 'admin_prodi', 'mitra']);
    }

    public static function form(Schema $schema): Schema
    {
        return BimbinganForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BimbingansTable::configure($table);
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
            'index' => ListBimbingans::route('/'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user->hasRole('admin_kampus') || $user->hasRole('admin_prodi')) {
            return $query;
        }

        if ($user->hasRole('mitra') && $user->mitra) {
            return $query->whereHas('mahasiswa.lamarans', function ($q) use ($user) {
                $q->where('status', 'diterima')
                    ->whereHas('lowongan', function ($q2) use ($user) {
                    $q2->where('mitra_id', $user->mitra->id);
                }
                );
            });
        }

        if ($user->hasRole('dosen_pembimbing')) {
            return $query->where('dosen_id', $user->id);
        }

        if ($user->hasRole('mahasiswa')) {
            return $query->whereHas('mahasiswa', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        return $query;
    }
}
