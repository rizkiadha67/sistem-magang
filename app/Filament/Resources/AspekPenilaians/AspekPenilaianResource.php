<?php

namespace App\Filament\Resources\AspekPenilaians;

use App\Filament\Resources\AspekPenilaians\Pages\CreateAspekPenilaian;
use App\Filament\Resources\AspekPenilaians\Pages\EditAspekPenilaian;
use App\Filament\Resources\AspekPenilaians\Pages\ListAspekPenilaians;
use App\Filament\Resources\AspekPenilaians\Schemas\AspekPenilaianForm;
use App\Filament\Resources\AspekPenilaians\Tables\AspekPenilaiansTable;
use App\Models\AspekPenilaian;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AspekPenilaianResource extends Resource
{
    protected static ?string $model = AspekPenilaian::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $recordTitleAttribute = 'nama_aspek';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Aspek Penilaian';

    protected static ?string $modelLabel = 'Aspek Penilaian';
    protected static ?string $pluralModelLabel = 'Daftar Aspek Penilaian';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole(['admin_kampus', 'admin_prodi']);
    }

    public static function form(Schema $schema): Schema
    {
        return AspekPenilaianForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AspekPenilaiansTable::configure($table);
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
            'index' => ListAspekPenilaians::route('/'),
            'create' => CreateAspekPenilaian::route('/create'),
            'edit' => EditAspekPenilaian::route('/{record}/edit'),
        ];
    }
}
