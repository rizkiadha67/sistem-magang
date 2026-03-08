<?php

namespace App\Filament\Resources\Mahasiswas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Tabs;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MahasiswaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Tabs::make('Tabs')
            ->tabs([
                // TAB 1: DATA AKADEMIK
                Tabs\Tab::make('Data Akademik')
                ->icon('heroicon-m-academic-cap')
                ->schema([
                    Select::make('user_id')
                    ->label('Akun Pengguna')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->helperText('Pilih akun user yang sesuai dengan mahasiswa ini.')
                    ->disabled(fn() => auth()->user()->hasAnyRole(['mahasiswa', 'dosen_pembimbing']))
                    ->columnSpanFull(),
                    TextInput::make('nim')
                    ->label('NIM')
                    ->required()
                    ->numeric()
                    ->disabled(fn() => auth()->user()->hasAnyRole(['mahasiswa', 'dosen_pembimbing']))
                    ->maxLength(20),
                    TextInput::make('prodi')
                    ->label('Program Studi')
                    ->required()
                    ->maxLength(100),
                    TextInput::make('semester')
                    ->label('Semester')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(14),
                    TextInput::make('ipk')
                    ->label('IPK')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(4)
                    ->step(0.01),
                ])->columns(2),

                // TAB 2: PROFIL & KONTAK
                Tabs\Tab::make('Profil & Kontak')
                ->icon('heroicon-m-user')
                ->schema([
                    TextInput::make('tempat_lahir')
                    ->label('Tempat Lahir')
                    ->maxLength(100),
                    DatePicker::make('tanggal_lahir')
                    ->label('Tanggal Lahir'),
                    Textarea::make('alamat_domisili')
                    ->label('Alamat Domisili')
                    ->columnSpanFull(),
                    TextInput::make('no_telp')
                    ->label('No. Telepon / WhatsApp')
                    ->tel()
                    ->maxLength(20),
                    TextInput::make('linkedin_url')
                    ->label('Profil LinkedIn')
                    ->url()
                    ->maxLength(255),
                    TextInput::make('github_url')
                    ->label('Profil GitHub / Portofolio')
                    ->url()
                    ->maxLength(255),
                    TextInput::make('website_url')
                    ->label('Website Pribadi')
                    ->url()
                    ->maxLength(255),
                ])->columns(2),

                // TAB 3: RESUME / CV PROFESIONAL (AI READY)
                Tabs\Tab::make('CV Profesional')
                ->icon('heroicon-m-document-text')
                ->schema([
                    Textarea::make('tentang_saya')
                    ->label('Tentang Saya (Summary)')
                    ->helperText('Ringkasan singkat tentang profil profesional Anda.')
                    ->rows(4)
                    ->columnSpanFull(),
                    TagsInput::make('keterampilan')
                    ->label('Keterampilan (Skills)')
                    ->placeholder('Ketik skill lalu tekan Enter (mis. Laravel, React, Photoshop)')
                    ->columnSpanFull(),

                    Repeater::make('pengalaman_kerja')
                    ->label('Pengalaman Kerja')
                    ->addActionLabel('Tambah Pengalaman')
                    ->schema([
                        TextInput::make('posisi')
                        ->label('Posisi / Jabatan')
                        ->required(),
                        TextInput::make('perusahaan')
                        ->label('Nama Perusahaan')
                        ->required(),
                        DatePicker::make('tanggal_mulai')
                        ->label('Mulai'),
                        DatePicker::make('tanggal_selesai')
                        ->label('Selesai (Kosongkan jika masih bekerja)'),
                        Textarea::make('deskripsi')
                        ->label('Deskripsi Pekerjaan / Pencapaian')
                        ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->collapsed(),

                    Repeater::make('pendidikan_formal')
                    ->label('Riwayat Pendidikan')
                    ->addActionLabel('Tambah Pendidikan')
                    ->schema([
                        TextInput::make('institusi')
                        ->label('Nama Institusi / Universitas')
                        ->required(),
                        TextInput::make('jurusan')
                        ->label('Bidang Studi / Jurusan')
                        ->required(),
                        TextInput::make('tahun_lulus')
                        ->label('Tahun Lulus (Contoh: 2026)')
                        ->numeric(),
                        TextInput::make('ipk')
                        ->label('IPK')
                        ->numeric(),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->collapsed(),

                    Repeater::make('sertifikasi')
                    ->label('Sertifikasi Profesional')
                    ->addActionLabel('Tambah Sertifikasi')
                    ->schema([
                        TextInput::make('nama_sertifikasi')
                        ->label('Nama Sertifikasi')
                        ->required(),
                        TextInput::make('penerbit')
                        ->label('Penerbit (Issuer)')
                        ->required(),
                        TextInput::make('tahun')
                        ->label('Tahun Perolehan')
                        ->numeric(),
                        TextInput::make('url_kredensial')
                        ->label('URL Bukti (Opsional)')
                        ->url(),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->collapsed(),
                ]),

                // TAB 4: DOKUMEN & STATUS
                Tabs\Tab::make('Dokumen & Status')
                ->icon('heroicon-m-folder')
                ->schema([
                    Section::make('File Asli')
                    ->description('Unggah dokumen CV dan portofolio dalam format PDF. Di masa depan CV ini akan dibaca otomatis oleh AI.')
                    ->schema([
                        FileUpload::make('cv_path')
                        ->label('Curriculum Vitae (PDF)')
                        ->directory('mahasiswa/cv')
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(5120),
                        FileUpload::make('portofolio_path')
                        ->label('Portofolio Tambahan (PDF/Gambar)')
                        ->directory('mahasiswa/portofolio')
                        ->acceptedFileTypes(['image/*', 'application/pdf'])
                        ->maxSize(10240),
                    ])->columns(2),

                    Section::make('Validasi Data')
                    ->schema([
                        Toggle::make('is_validated')
                        ->label('Data Tervalidasi')
                        ->helperText('Aktifkan jika data administrasi dan CV mahasiswa ini sudah dikonfirmasi kebenarannya.')
                        ->disabled(fn() => auth()->user()->hasAnyRole(['mahasiswa', 'dosen_pembimbing']))
                        ->default(false),
                    ]),
                ]),
            ])->columnSpanFull(),
        ]);
    }
}
