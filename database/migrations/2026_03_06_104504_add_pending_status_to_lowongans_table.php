<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration 
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE lowongans MODIFY COLUMN status ENUM('pending', 'buka', 'tutup') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE lowongans MODIFY COLUMN status ENUM('buka', 'tutup') DEFAULT 'buka'");
    }
};
