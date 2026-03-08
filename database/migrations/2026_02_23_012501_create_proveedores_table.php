<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('proveedores', function (Blueprint $table) {
            $table->id();

            $table->string('nombre', 160);
            $table->string('razon_social', 190)->nullable();
            $table->string('rfc', 20)->nullable();

            $table->string('contacto', 160)->nullable();
            $table->string('email', 190)->nullable();
            $table->string('telefono', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();

            $table->string('direccion', 255)->nullable();
            $table->string('ciudad', 80)->nullable();
            $table->string('estado', 80)->nullable();
            $table->string('codigo_postal', 10)->nullable();

            $table->string('condiciones_pago', 120)->nullable(); // contado, 15 días, etc.
            $table->unsignedTinyInteger('tiempo_entrega_dias')->default(1); // lead time
            $table->decimal('calificacion', 3, 2)->default(5.00); // 0-5 (para “pro”)
            $table->boolean('activo')->default(true);

            $table->text('notas')->nullable();

            $table->timestamps();

            $table->index(['nombre', 'activo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedores');
    }
};
