<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::table('hasil_spk_detail', function (Blueprint $table) {
        if (Schema::hasColumn('hasil_spk_detail', 'normalized_score')) {
            $table->dropColumn('normalized_score');
        }
        if (Schema::hasColumn('hasil_spk_detail', 'weighted_score')) {
            $table->dropColumn('weighted_score');
        }
    });
}


public function down()
{
    Schema::table('hasil_spk_detail', function (Blueprint $table) {
        $table->decimal('normalized_score', 10, 8)->nullable();
        $table->decimal('weighted_score', 10, 8)->nullable();
    });
}
};
