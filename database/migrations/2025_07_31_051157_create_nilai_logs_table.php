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
        Schema::create('nilai_logs', function (Blueprint $t) {
    $t->id();
    $t->foreignId('nilai_id')->constrained('nilai_santris')->cascadeOnDelete();
    $t->json('before_json')->nullable();
    $t->json('after_json')->nullable();
    $t->string('action'); // created, updated, deleted
    $t->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
    $t->timestamp('acted_at')->useCurrent();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_logs');
    }
};
