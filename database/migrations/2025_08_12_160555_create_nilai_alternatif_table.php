<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNilaiAlternatifTable extends Migration
{
    public function up()
    {
Schema::create('nilai_alternatif', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('santri_id');
    $table->unsignedBigInteger('kriteria_id');
    $table->unsignedBigInteger('mapel_id')->nullable();
    $table->unsignedBigInteger('periode_id')->nullable();
    $table->unsignedBigInteger('kelas_id')->nullable();
    $table->decimal('nilai', 8, 2);
    $table->timestamps();

    // foreign key di-skip dulu supaya migrasi berhasil
});

    }

    public function down()
    {
        Schema::dropIfExists('nilai_alternatif');
    }
}
