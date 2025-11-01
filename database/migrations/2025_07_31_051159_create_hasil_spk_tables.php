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
        Schema::create('hasil_spk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete()->index();
            $table->foreignId('mapel_id')->constrained('mapel')->cascadeOnDelete()->index();
            $table->foreignId('periode_id')->nullable()->constrained('periode')->nullOnDelete()->index(); // nullable karena ada kasus tanpa periode
            $table->string('metode')->default('SAW');
            $table->json('parameter_json')->nullable(); // Simpan bobot dsb
            $table->enum('status', ['DRAFT', 'FINALIZED'])->default('DRAFT'); // ✅ TAMBAHAN: status
            $table->foreignId('finalized_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('finalized_at')->nullable();
            $table->timestamps();
        });

        Schema::create('hasil_spk_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hasil_spk_id')->constrained('hasil_spk')->cascadeOnDelete()->index();
            $table->foreignId('santri_id')->constrained('santri')->cascadeOnDelete()->index();
            $table->decimal('skor', 8, 4)->nullable(); // ✅ PERBAIKI: precision lebih besar
            $table->decimal('normalized_score', 8, 4)->nullable(); // ✅ TAMBAHAN: kolom yang hilang
            $table->decimal('weighted_score', 8, 4)->nullable(); // ✅ TAMBAHAN: kolom yang hilang  
            $table->unsignedInteger('ranking');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_spk_detail');
        Schema::dropIfExists('hasil_spk');
    }
};