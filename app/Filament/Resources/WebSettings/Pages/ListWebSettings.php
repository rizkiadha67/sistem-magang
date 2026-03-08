<?php

namespace App\Filament\Resources\WebSettings\Pages;

use App\Filament\Resources\WebSettings\WebSettingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListWebSettings extends ListRecords
{
    protected static string $resource = WebSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Pengaturan'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua')
            ->badge(\App\Models\WebSetting::count()),

            'general' => Tab::make('General')
            ->modifyQueryUsing(fn(Builder $query) => $query->where('group', 'General'))
            ->badge(\App\Models\WebSetting::where('group', 'General')->count()),

            'beranda' => Tab::make('Beranda')
            ->modifyQueryUsing(fn(Builder $query) => $query->where('group', 'Beranda'))
            ->badge(\App\Models\WebSetting::where('group', 'Beranda')->count()),

            'layanan' => Tab::make('Layanan')
            ->modifyQueryUsing(fn(Builder $query) => $query->where('group', 'Layanan'))
            ->badge(\App\Models\WebSetting::where('group', 'Layanan')->count()),

            'tentang' => Tab::make('Tentang')
            ->modifyQueryUsing(fn(Builder $query) => $query->where('group', 'Tentang'))
            ->badge(\App\Models\WebSetting::where('group', 'Tentang')->count()),

            'kontak' => Tab::make('Kontak')
            ->modifyQueryUsing(fn(Builder $query) => $query->where('group', 'Kontak'))
            ->badge(\App\Models\WebSetting::where('group', 'Kontak')->count()),
        ];
    }
}
