<?php

namespace App\Filament\Resources\SupervisorMitras;

use App\Filament\Resources\SupervisorMitras\Pages\CreateSupervisorMitra;
use App\Filament\Resources\SupervisorMitras\Pages\EditSupervisorMitra;
use App\Filament\Resources\SupervisorMitras\Pages\ListSupervisorMitras;
use App\Filament\Resources\SupervisorMitras\Schemas\SupervisorMitraForm;
use App\Filament\Resources\SupervisorMitras\Tables\SupervisorMitrasTable;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SupervisorMitraResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $slug = 'supervisor-mitra';

    protected static string|\UnitEnum|null $navigationGroup = 'Data Master';

    protected static ?string $navigationLabel = 'Staff Supervisor';

    protected static ?string $modelLabel = 'Supervisor';

    protected static ?string $pluralModelLabel = 'Staff Supervisor';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole(['admin_kampus', 'admin_prodi']);
    }

    public static function form(Schema $schema): Schema
    {
        return SupervisorMitraForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SupervisorMitrasTable::configure($table);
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
            'index' => ListSupervisorMitras::route('/'),
            'create' => CreateSupervisorMitra::route('/create'),
            'edit' => EditSupervisorMitra::route('/{record}/edit'),
        ];
    }
}
