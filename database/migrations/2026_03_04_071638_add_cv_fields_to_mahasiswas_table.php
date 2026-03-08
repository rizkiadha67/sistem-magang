<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            // Data Pribadi Dasar
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat_domisili')->nullable();
            $table->string('no_telp')->nullable();

            // Tautan Profesional
            $table->string('linkedin_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('website_url')->nullable();

            // Data Profesional (Mendukung Ekstraksi AI JSON)
            $table->text('tentang_saya')->nullable();
            $table->json('keterampilan')->nullable(); // Array of strings
            $table->json('pengalaman_kerja')->nullable(); // Array of objects
            $table->json('pendidikan_formal')->nullable(); // Array of objects
            $table->json('sertifikasi')->nullable(); // Array of objects
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->dropColumn([
                'tempat_lahir',
                'tanggal_lahir',
                'alamat_domisili',
                'no_telp',
                'linkedin_url',
                'github_url',
                'website_url',
                'tentang_saya',
                'keterampilan',
                'pengalaman_kerja',
                'pendidikan_formal',
                'sertifikasi',
            ]);
        });
    }
};
