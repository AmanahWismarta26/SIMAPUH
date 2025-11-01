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
        Schema::table('rekap_nilai', function (Blueprint $table) {
            $table->unsignedSmallInteger('ranking')->nullable()->after('aspek_total');
            $table->decimal('skor_spk', 8, 4)->nullable()->after('ranking');
            $table->timestamp('finalisasi_at')->nullable()->after('skor_spk');
            
            // Add index for better performance on SPK queries
            $table->index(['kelas_id', 'mapel_id', 'periode_id', 'ranking']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekap_nilai', function (Blueprint $table) {
            $table->dropIndex(['kelas_id', 'mapel_id', 'periode_id', 'ranking']);
            $table->dropColumn(['ranking', 'skor_spk', 'finalisasi_at']);
        });
    }
};