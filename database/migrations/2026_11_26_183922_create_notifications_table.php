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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', [
                'upcoming_concert',
                'invite_accepted',
                'friend_same_concert',
                'wrapped_ready',
            ]);
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable();        // Ex: {"event_id": 3} para abrir ao clicar
            $table->dateTime('read_at')->nullable(); // NULL = notificação não lida
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
