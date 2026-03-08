<?php

namespace App\Filament\Resources\WebSettings\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Schema;

class WebSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            // Context Banner
            Section::make('📍 Informasi Pengaturan')
            ->description(fn($record) => $record
        ? "Halaman: <strong>{$record->group}</strong> › Bagian: <strong>{$record->section}</strong> › Pengaturan: <strong>{$record->label}</strong>"
        : 'Isi data pengaturan baru di bawah ini.')
            ->schema([
                \Filament\Forms\Components\TextInput::make('group')
                ->label('Halaman')
                ->required()
                ->disabled(fn($record) => $record !== null)
                ->dehydrated(fn($record) => $record === null)
                ->helperText('Halaman tempat konten ini ditampilkan.'),
                \Filament\Forms\Components\TextInput::make('section')
                ->label('Bagian/Section')
                ->required()
                ->disabled(fn($record) => $record !== null)
                ->dehydrated(fn($record) => $record === null)
                ->helperText('Bagian spesifik di dalam halaman.'),
                \Filament\Forms\Components\TextInput::make('label')
                ->label('Nama Pengaturan')
                ->required()
                ->disabled()
                ->dehydrated(false)
                ->helperText('Nama internal pengaturan ini.'),
            ])
            ->columns(['md' => 3]),

            // Content Editor Section
            Section::make('✏️ Edit Konten')
            ->description('Ubah nilai konten di bawah ini. Perubahan akan langsung terlihat di website setelah disimpan.')
            ->schema([
                TextInput::make('value')
                ->label('Konten/Nilai')
                ->required()
                ->columnSpanFull()
                ->helperText('Isi atau ubah teks konten di sini.')
                ->visible(fn($record) => !$record || in_array($record->type, ['text', 'url'])),

                Textarea::make('value')
                ->label('Konten/Nilai')
                ->required()
                ->rows(6)
                ->columnSpanFull()
                ->helperText('Isi paragraf atau deskripsi panjang di sini.')
                ->visible(fn($record) => $record && $record->type === 'textarea'),

                FileUpload::make('value')
                ->label('Gambar/Logo')
                ->image()
                ->directory('settings')
                ->imagePreviewHeight('150')
                ->columnSpanFull()
                ->helperText('Unggah gambar atau logo baru.')
                ->visible(fn($record) => $record && $record->type === 'image'),
            ]),
        ]);
    }
}
