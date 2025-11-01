<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{public function up(): void
    {
        Schema::table('hasil_spk', function (Blueprint $table) {
            $table->string('dokumen_path')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('hasil_spk', function (Blueprint $table) {
            $table->dropColumn('dokumen_path');
        });
    }
};
