<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('mapels', function (Blueprint $table) {
        $table->foreignId('tingkatan_id')->nullable()->constrained()->nullOnDelete();
    });
}

public function down(): void
{
    Schema::table('mapels', function (Blueprint $table) {
        $table->dropForeign(['tingkatan_id']);
        $table->dropColumn('tingkatan_id');
    });
}

};
