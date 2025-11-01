<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('aspek_penilaians', function (Blueprint $table) {
        $table->string('kelas', 50)->change(); // Ubah dari integer ke string
    });
}

public function down()
{
    Schema::table('aspek_penilaians', function (Blueprint $table) {
        $table->unsignedBigInteger('kelas')->change();
    });
}
};
