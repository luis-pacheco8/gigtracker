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
        Schema::create('user_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('ticket_file_path')->nullable(); // PDF/Imagem (disco local ou Azure Blob)
            $table->string('qr_code_data')->nullable();     // Código p/ o Modal de QR Code
            $table->string('seat_info')->nullable();        // Ex: "Plateia em Pé"
            $table->decimal('price', 8, 2)->nullable();     // Preço em € (ex: 65.00)
            $table->boolean('is_public')->default(true);    // Permite avisar amigos do mesmo concerto
            $table->unsignedTinyInteger('rating')->nullable(); // Nota 1–5★ após o concerto
            $table->text('notes')->nullable();              // Memórias pessoais
            $table->timestamps();

            // Cada utilizador tem 1 entrada única por concerto na Carteira/Passaporte
            $table->unique(['user_id', 'event_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_tickets');
    }
};
