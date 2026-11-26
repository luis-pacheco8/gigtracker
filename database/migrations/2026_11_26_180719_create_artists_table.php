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
        Schema::create('artists', function (Blueprint $table) {
            $table->id();
            $table->string('name')->index();
            $table->string('genre')->nullable();
            $table->string('image_url')->nullable();

            // IDs externos das APIs (evitam duplicar o mesmo artista quando importamos dados!)
            $table->string('deezer_id')->unique()->nullable();
            $table->string('musicbrainz_id')->unique()->nullable(); // Usado pela Setlist.fm API

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artists');
    }
};
