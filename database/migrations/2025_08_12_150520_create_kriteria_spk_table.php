<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKriteriaSpkTable extends Migration
{
    public function up()
    {
        Schema::create('kriteria_spk', function (Blueprint $table) {
            $table->id();
            $table->string('nama_aspek');
            $table->decimal('bobot', 5, 2);
            $table->enum('tipe', ['benefit', 'cost'])->default('benefit');
            $table->unsignedBigInteger('periode_id');
            $table->unsignedBigInteger('kelas_id');
            $table->unsignedBigInteger('mapel_id');
            $table->timestamps();

            // foreign keys jika ada tabel periode, kelas, mapel
            // $table->foreign('periode_id')->references('id')->on('periodes')->onDelete('cascade');
            // $table->foreign('kelas_id')->references('id')->on('kelas')->onDelete('cascade');
            // $table->foreign('mapel_id')->references('id')->on('mapels')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kriteria_spk');
    }
}
