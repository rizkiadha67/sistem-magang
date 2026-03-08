<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::table('mitras', function (Blueprint $table) {
            $table->string('nama_pic')->nullable()->after('nama_perusahaan');
            $table->string('jabatan_pic')->nullable()->after('nama_pic');
            $table->string('email_pic')->nullable()->after('jabatan_pic');
            $table->string('telepon_pic')->nullable()->after('email_pic');
            $table->string('website')->nullable()->after('telepon_pic');
            $table->string('bidang_usaha')->nullable()->after('website');
        });
    }

    public function down(): void
    {
        Schema::table('mitras', function (Blueprint $table) {
            $table->dropColumn(['nama_pic', 'jabatan_pic', 'email_pic', 'telepon_pic', 'website', 'bidang_usaha']);
        });
    }
};
