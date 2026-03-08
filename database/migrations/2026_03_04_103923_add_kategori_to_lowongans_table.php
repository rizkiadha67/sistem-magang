<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::table('lowongans', function (Blueprint $table) {
            $table->enum('kategori', ['magang', 'kerja'])->default('magang')->after('tipe_kerja');
        });
    }

    public function down(): void
    {
        Schema::table('lowongans', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }
};
