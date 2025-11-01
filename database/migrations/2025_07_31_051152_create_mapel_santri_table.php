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
        Schema::create('mapel_santri', function (Blueprint $t) {
    $t->id();
    $t->foreignId('santri_id')->constrained()->cascadeOnDelete();
    $t->foreignId('mapel_id')->constrained()->cascadeOnDelete();
    $t->foreignId('periode_id')->constrained()->cascadeOnDelete();
    $t->boolean('is_active')->default(true);
    $t->timestamp('archived_at')->nullable();
    $t->boolean('nilai_lengkap')->default(false);
    $t->unsignedTinyInteger('progress_penilaian')->default(0); // 0-100
    $t->timestamps();

    $t->unique(['santri_id','mapel_id','periode_id']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mapel_santri');
    }
};
