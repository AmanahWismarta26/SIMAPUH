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
       Schema::create('kunci_nilais', function (Blueprint $table) {
    $table->id();
    $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
    $table->foreignId('mapel_id')->constrained()->cascadeOnDelete();
    $table->foreignId('periode_id')->constrained()->cascadeOnDelete();
    $table->boolean('is_locked')->default(false);
    $table->timestamps();

    $table->unique(['kelas_id', 'mapel_id', 'periode_id']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunci_nilais');
    }
};
