<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNilaiKriteriaSpkTable extends Migration
{
    public function up()
    {
        Schema::create('nilai_kriteria_spk', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('santri_id');
            $table->unsignedBigInteger('kriteria_spk_id');
            $table->unsignedBigInteger('periode_id');
            $table->unsignedBigInteger('kelas_id');
            $table->unsignedBigInteger('mapel_id');
            $table->decimal('nilai', 8, 2);
            $table->timestamps();

            // foreign keys jika ada
            // $table->foreign('santri_id')->references('id')->on('santris')->onDelete('cascade');
            // $table->foreign('kriteria_spk_id')->references('id')->on('kriteria_spk')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('nilai_kriteria_spk');
    }
}
