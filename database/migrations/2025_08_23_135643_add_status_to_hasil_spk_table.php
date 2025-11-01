<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_spk', function (Blueprint $table) {
            // Cek apakah kolom status belum ada
            if (!Schema::hasColumn('hasil_spk', 'status')) {
                // ✅ PERBAIKAN: Gunakan enum, bukan string
                $table->enum('status', ['DRAFT', 'FINALIZED'])
                      ->default('DRAFT')
                      ->after('parameter_json');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hasil_spk', function (Blueprint $table) {
            if (Schema::hasColumn('hasil_spk', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};