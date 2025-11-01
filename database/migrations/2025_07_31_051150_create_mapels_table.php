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
        Schema::create('mapels', function (Blueprint $t) {
    $t->id();
    $t->unsignedTinyInteger('kelas')->nullable();
    $t->string('nama'); // Al-Qur’an, Hadis, Nahwu, ...
    $t->string('kode')->nullable();
    $t->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mapels');
    }
};
