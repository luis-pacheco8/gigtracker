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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique()->nullable();
            $table->string('email')->unique();

            // Controlo de Acessos (Visitante vs User vs Admin)
            $table->enum('role', ['user', 'admin'])->default('user');

            // Perfil & Autenticação Externa OAuth 2.0 (Google / Spotify)
            $table->string('avatar_url')->nullable();
            $table->string('bio', 280)->nullable();
            $table->enum('oauth_provider', ['google', 'spotify']);
            $table->string('oauth_id');

            // Preferências Musicais & Música em Destaque 30s (UC02)
            $table->enum('preferred_platform', ['spotify', 'apple_music', 'deezer', 'youtube_music'])
                ->default('spotify');
            $table->string('featured_track_title')->nullable();
            $table->string('featured_track_artist')->nullable();
            $table->string('featured_track_preview_url')->nullable();
            $table->string('featured_track_cover_url')->nullable();

            $table->rememberToken();
            $table->timestamps();

            // Impede contas duplicadas para o mesmo utilizador no mesmo fornecedor OAuth
            $table->unique(['oauth_provider', 'oauth_id']);
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('sessions');
    }
};
