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
        Schema::create('nilai_santris', function (Blueprint $t) {
    $t->id();
    $t->foreignId('santri_id')->constrained()->cascadeOnDelete();
    $t->foreignId('mapel_id')->constrained()->cascadeOnDelete();
    $t->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
    $t->foreignId('periode_id')->constrained()->cascadeOnDelete();
    $t->foreignId('aspek_penilaian_id')->constrained('aspek_penilaians')->cascadeOnDelete();
    $t->unsignedTinyInteger('nilai'); // 0-100
    $t->boolean('is_archived')->default(false);
    $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
    $t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
    // $t->foreignId('as_penguji_id')->nullable()->constrained('users')->nullOnDelete(); // jika delegasi
    $t->foreignId('penguji_utama_id')->nullable()->constrained('users')->nullOnDelete();
    $t->foreignId('penguji_delegasi_id')->nullable()->constrained('users')->nullOnDelete();
    $t->timestamps();
    $t->unique(
    ['santri_id','mapel_id','kelas_id','periode_id','aspek_penilaian_id'],
    'uniq_nilai_santri'
);

});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_santri');
    }
};
