<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Tipos más comunes en comida e-commerce
            // cash_pickup = efectivo al recoger en sucursal
            // card        = tarjeta guardada (tokenizada en un proveedor o solo metadata)
            // wallet      = saldo/monedero (opcional)
            // transfer    = transferencia (opcional)
            $table->string('type', 30); // 'cash_pickup','card','wallet','transfer'

            // Para tarjetas / integraciones
            $table->string('provider', 30)->nullable(); // 'stripe','paypal','mercadopago', etc.
            $table->string('provider_ref', 120)->nullable(); // token/id del proveedor (NUNCA CVV)

            // Metadata de tarjeta (segura)
            $table->string('brand', 30)->nullable(); // visa/mastercard/amex...
            $table->string('last4', 4)->nullable();
            $table->unsignedTinyInteger('exp_month')->nullable();
            $table->unsignedSmallInteger('exp_year')->nullable();

            // UI / etiquetado
            $table->string('label', 60)->nullable(); // "Mi Visa", "Tarjeta nómina", etc.

            $table->boolean('is_default')->default(false);
            $table->boolean('active')->default(true);

            $table->timestamps();

            $table->index(['user_id', 'type']);
            $table->index(['user_id', 'is_default']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
