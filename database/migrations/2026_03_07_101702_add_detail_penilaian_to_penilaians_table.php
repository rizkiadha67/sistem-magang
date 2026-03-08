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
        Schema::table('penilaians', function (Blueprint $table) {
            $table->json('detail_nilai_mitra')->nullable()->after('nilai_mitra');
            $table->json('detail_nilai_dosen')->nullable()->after('nilai_dosen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penilaians', function (Blueprint $table) {
            $table->dropColumn(['detail_nilai_mitra', 'detail_nilai_dosen']);
        });
    }
};
