<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('promo_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('vendedor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('cliente_id')->constrained('users')->cascadeOnDelete();

            $table->string('canal', 20); // whatsapp | email
            $table->string('asunto')->nullable();
            $table->text('mensaje');

            $table->timestamp('opened_at')->nullable();
            $table->timestamps();

            $table->index(['vendedor_id', 'cliente_id', 'canal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_logs');
    }
};
