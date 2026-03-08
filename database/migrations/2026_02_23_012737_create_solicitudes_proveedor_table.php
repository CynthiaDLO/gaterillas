<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('solicitudes_proveedor', function (Blueprint $table) {
            $table->id();

            $table->foreignId('proveedor_id')->constrained('proveedores')->cascadeOnDelete();
            $table->foreignId('materia_prima_id')->constrained('materias_primas')->cascadeOnDelete();

            $table->unsignedInteger('cantidad_solicitada')->default(0);
            $table->enum('estado', ['enviada', 'recibida', 'cancelada'])->default('enviada');

            $table->timestamp('enviada_en')->nullable();
            $table->timestamp('simulacion_restock_en')->nullable(); // ahora + 60s
            $table->foreignId('solicitado_por')->nullable()->constrained('users')->nullOnDelete();

            $table->string('canal', 20)->default('demo'); // demo|email|whatsapp|tel
            $table->text('nota')->nullable();

            $table->timestamps();

            $table->index(['estado', 'enviada_en']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes_proveedor');
    }
};
