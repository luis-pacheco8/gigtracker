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
        Schema::create('user_wrapped', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('period_type', ['weekly', 'monthly', 'yearly']);
            $table->string('period_label', 20); // Ex: "2026-W47", "2026-11", "2026"
            $table->dateTime('unlocks_at');     // Data/hora de fim do Countdown (Fase 1 -> 2)
            $table->boolean('is_unlocked')->default(false);
            $table->dateTime('opened_at')->nullable(); // NULL = pronto a abrir; preenchido = já aberto (Fase 3)
            $table->json('top_artists')->nullable();
            $table->json('top_tracks')->nullable();
            $table->json('stats_summary')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'period_type', 'period_label']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_wrapped');
    }
};
