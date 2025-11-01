<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('tingkatan_id')->constrained()->cascadeOnDelete();
            $t->foreignId('periode_id')->constrained()->cascadeOnDelete();
            $t->string('nama_kelas'); // ini yang seharusnya
            $t->boolean('is_active')->default(true);
            $t->boolean('is_excluded_from_ranking')->default(false);
            $t->timestamps();
            $t->unique(['tingkatan_id','periode_id','nama_kelas']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};

