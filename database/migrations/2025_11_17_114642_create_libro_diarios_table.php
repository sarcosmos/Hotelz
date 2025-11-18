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
        Schema::create('libro_diario', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('cuenta', 255); // Ej: "Ingresos", "Gastos", "Activos", etc.
            $table->string('descripcion', 500);
            $table->string('tipo', 50); // 'debe' o 'haber'
            $table->decimal('monto', 10, 2);
            $table->string('referencia', 100)->nullable(); // Número de factura, reserva, etc.
            $table->string('modulo_origen', 100)->nullable(); // 'facturas', 'reservas', 'gastos', etc.
            $table->foreignId('registro_id')->nullable(); // ID del registro en el módulo de origen
            $table->timestamps();

            // Índices para mejor performance
            $table->index('fecha');
            $table->index('cuenta');
            $table->index('tipo');
            $table->index('modulo_origen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libro_diario');
    }
};