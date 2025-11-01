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
    Schema::create('penguji_mapel_kelas', function (Blueprint $t) {
    $t->id();
    $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
    $t->foreignId('mapel_id')->constrained()->cascadeOnDelete();
    $t->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
    $t->foreignId('periode_id')->constrained()->cascadeOnDelete();
    $t->timestamps();

    $t->unique(['user_id','mapel_id','kelas_id','periode_id']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('penguji_mapel_kelas');
}

};
