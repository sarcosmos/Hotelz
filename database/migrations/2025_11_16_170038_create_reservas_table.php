<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            
            // Claves foráneas
            $table->foreignId('cliente_id')
                  ->constrained('clientes')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
                  
            $table->foreignId('habitacion_id')
                  ->constrained('habitaciones')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            
            // Fechas de la reserva
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            
            // Información financiera
            $table->decimal('total', 10, 2)
                  ->default(0.00)
                  ->comment('Total de la reserva en moneda local');
            
            // Estado de la reserva
            $table->enum('estado', [
                'pendiente',
                'confirmada', 
                'activa',
                'completada',
                'cancelada'
            ])->default('pendiente');
            
            // Timestamps
            $table->timestamps();
            
            // Índices para optimizar consultas
            $table->index(['fecha_inicio', 'fecha_fin']);
            $table->index('estado');
            $table->index(['cliente_id', 'created_at']);
            $table->index(['habitacion_id', 'fecha_inicio']);
        });

        // Para SQLite, la validación de fechas se hará a nivel de aplicación
        // ya que SQLite tiene limitaciones con CHECK constraints complejos
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
