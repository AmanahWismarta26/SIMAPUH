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
        Schema::create('delegasi_penguji', function (Blueprint $t) {
    $t->id();
    $t->foreignId('penguji_id')->constrained('users')->cascadeOnDelete();
    $t->foreignId('pengganti_id')->constrained('users')->cascadeOnDelete();
    $t->foreignId('mapel_id')->constrained()->cascadeOnDelete();
    $t->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
    $t->foreignId('periode_id')->constrained()->cascadeOnDelete();
    $t->timestamp('mulai');
    $t->timestamp('selesai')->useCurrent();
    $t->string('keterangan')->nullable();
    $t->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delegasi_penguji');
    }
};
