<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('message_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('vendedor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('cliente_id')->constrained('users')->cascadeOnDelete();

            $table->string('canal', 20); // email|sms|whatsapp
            $table->string('destino', 190)->nullable(); // email o teléfono
            $table->string('asunto', 190)->nullable();
            $table->text('mensaje');

            $table->string('status', 20)->default('simulated'); // simulated|sent|failed
            $table->string('error', 255)->nullable();

            $table->timestamps();

            $table->index(['vendedor_id', 'cliente_id']);
            $table->index(['canal', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_logs');
    }
};
