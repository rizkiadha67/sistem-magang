<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            TextInput::make('nama')
            ->label('Nama Lengkap')
            ->required(),
            TextInput::make('nim')
            ->label('NIM'),
            TextInput::make('perusahaan_magang')
            ->label('Perusahaan Magang/Kerja')
            ->required(),
            TextInput::make('posisi')
            ->label('Posisi/Jabatan')
            ->required(),
            Textarea::make('kutipan')
            ->label('Testimoni/Kutipan')
            ->required()
            ->columnSpanFull(),
            FileUpload::make('foto_path')
            ->label('Foto Profil')
            ->image()
            ->directory('testimonials'),
            TextInput::make('angkatan')
            ->label('Angkatan/Tahun'),
            Toggle::make('is_active')
            ->label('Tampilkan di Website')
            ->default(true)
            ->required(),
        ]);
    }
}
