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
        Schema::create('rekap_nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('periode_id')->constrained()->cascadeOnDelete();
            
            // Kolom rata-rata dan tracking aspek
            $table->decimal('rata_rata', 5, 2)->default(0);
            $table->boolean('nilai_lengkap')->default(false);
            $table->unsignedSmallInteger('aspek_terisi')->default(0);
            $table->unsignedSmallInteger('aspek_total')->default(0);
            
            // TAMBAHAN: Kolom untuk SPK
            $table->decimal('original_rata_rata', 5, 2)->nullable()->comment('Rata-rata asli sebelum SPK');
            $table->unsignedSmallInteger('ranking')->nullable()->comment('Ranking hasil SPK (1-10)');
            $table->decimal('skor_spk', 8, 6)->nullable()->comment('Skor hasil perhitungan SPK');
            $table->timestamp('finalisasi_at')->nullable()->comment('Waktu finalisasi SPK');
            
            // Kolom untuk menyimpan detail nilai per aspek (optional, untuk optimasi)
            $table->json('nilai_aspek')->nullable()->comment('Cache nilai per aspek untuk optimasi');
            
            $table->timestamps();
            
            // Indexes
            $table->unique(['santri_id', 'mapel_id', 'kelas_id', 'periode_id']);
            $table->index(['kelas_id', 'mapel_id', 'periode_id', 'rata_rata']);
            $table->index(['kelas_id', 'mapel_id', 'periode_id', 'ranking']);
            $table->index(['ranking']); // Index untuk query hasil SPK
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekap_nilai');
    }
};