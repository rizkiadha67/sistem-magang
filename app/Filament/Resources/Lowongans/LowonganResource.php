<?php

namespace App\Filament\Resources\Lowongans;

use App\Filament\Resources\Lowongans\Pages\CreateLowongan;
use App\Filament\Resources\Lowongans\Pages\EditLowongan;
use App\Filament\Resources\Lowongans\Pages\ListLowongans;
use App\Filament\Resources\Lowongans\Schemas\LowonganForm;
use App\Filament\Resources\Lowongans\Tables\LowongansTable;
use App\Models\Lowongan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LowonganResource extends Resource
{
    protected static ?string $model = Lowongan::class;
    protected static ?string $slug = 'lowongan';


    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $recordTitleAttribute = 'posisi';

    protected static string|\UnitEnum|null $navigationGroup = 'Magang';

    protected static ?string $navigationLabel = 'Lowongan Magang';

    protected static ?string $modelLabel = 'Lowongan';
    protected static ?string $pluralModelLabel = 'Lowongan Magang';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole(['admin_kampus', 'admin_prodi', 'mitra']);
    }

    public static function form(Schema $schema): Schema
    {
        return LowonganForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LowongansTable::configure($table);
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
            'index' => ListLowongans::route('/'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user->hasRole('mitra') && $user->mitra) {
            return $query->where('mitra_id', $user->mitra->id);
        }

        return $query;
    }
}
