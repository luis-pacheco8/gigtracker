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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artist_id')->constrained()->cascadeOnDelete();
            $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $table->string('custom_location_name')->nullable(); // Opção manual "Outro" do SRS
            $table->string('title')->nullable();                // Ex: "The Car Tour"
            $table->dateTime('event_date')->index();            // Data + hora p/ Countdown ao segundo
            $table->string('setlistfm_id')->unique()->nullable();
            $table->json('setlist_tracks')->nullable();         // Lista de músicas tocadas (JSON)
            $table->string('ticket_url')->nullable();           // Bilheteira oficial PT
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
