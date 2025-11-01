<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::table('rekap_nilai', function (Blueprint $table) {
        $table->decimal('original_rata_rata', 5, 2)->nullable()->after('rata_rata');
    });
}

public function down()
{
    Schema::table('rekap_nilai', function (Blueprint $table) {
        $table->dropColumn('original_rata_rata');
    });
}
};
