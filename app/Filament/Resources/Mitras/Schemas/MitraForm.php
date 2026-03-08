<?php

namespace App\Filament\Resources\Mitras\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MitraForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Section::make('Informasi Perusahaan')
            ->columns(2)
            ->schema([
                TextInput::make('nama_perusahaan')
                ->label('Nama Perusahaan')
                ->required()
                ->columnSpanFull(),
                TextInput::make('bidang_usaha')
                ->label('Bidang Usaha'),
                TextInput::make('website')
                ->label('Website')
                ->url(),
                Textarea::make('deskripsi')
                ->label('Deskripsi Perusahaan')
                ->columnSpanFull(),
                Textarea::make('alamat')
                ->label('Alamat')
                ->columnSpanFull(),
            ]),

            Section::make('Data PIC (Person In Charge)')
            ->columns(2)
            ->schema([
                TextInput::make('nama_pic')
                ->label('Nama PIC')
                ->required(),
                TextInput::make('jabatan_pic')
                ->label('Jabatan PIC'),
                TextInput::make('email_pic')
                ->label('Email PIC')
                ->email(),
                TextInput::make('telepon_pic')
                ->label('No. Telepon PIC')
                ->tel(),
            ]),

            Section::make('Akun & Status')
            ->columns(2)
            ->schema([
                Select::make('user_id')
                ->label('Akun Pengguna')
                ->relationship('user', 'email')
                ->searchable()
                ->preload()
                ->default(fn() => auth()->id())
                ->disabled(fn() => auth()->user()->hasRole('mitra'))
                ->required(),
                Toggle::make('is_verified')
                ->label('Sudah Diverifikasi')
                ->disabled(fn() => auth()->user()->hasRole('mitra'))
                ->default(false),
            ]),
        ]);
    }
}
