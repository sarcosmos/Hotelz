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
        // Eliminar y recrear la tabla con los nuevos tipos
        Schema::dropIfExists('reportes');
        
        Schema::create('reportes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->enum('tipo', ['ventas', 'ocupacion', 'clientes', 'contable']);
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->json('parametros')->nullable();
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            $table->index('tipo');
            $table->index('fecha_inicio');
            $table->index('fecha_fin');
            $table->index('usuario_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reportes');
        
        // Recrear la tabla original
        Schema::create('reportes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->enum('tipo', ['ventas', 'ocupacion', 'huespedes', 'contable', 'inventario']);
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->json('parametros')->nullable();
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            $table->index('tipo');
            $table->index('fecha_inicio');
            $table->index('fecha_fin');
            $table->index('usuario_id');
        });
    }
};