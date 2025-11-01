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
        Schema::create('aspek_penilaians', function (Blueprint $t) {
    $t->id();
    $t->foreignId('mapel_id')->constrained()->cascadeOnDelete();
    // $t->foreignId('tingkatan_id')->constrained()->cascadeOnDelete();
    $t->unsignedTinyInteger('kelas'); // nilai 7-12 misalnya

    $t->foreignId('periode_id')->nullable()->constrained()->nullOnDelete();
    $t->string('nama_aspek'); // Tajwid, Hafalan, ...
    $t->decimal('bobot',5,2)->nullable(); // untuk masa depan
    $t->timestamps();
    $t->unique(['mapel_id', 'kelas', 'periode_id', 'nama_aspek'], 'uniq_aspek');


});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspek_penilaians');
    }
};
