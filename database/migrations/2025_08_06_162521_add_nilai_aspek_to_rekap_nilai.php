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
        Schema::table('rekap_nilai', function (Blueprint $table) {
    $table->json('nilai_aspek')->nullable();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('rekap_nilai', function (Blueprint $table) {
        $table->dropColumn('nilai_aspek');
    });
}

};
