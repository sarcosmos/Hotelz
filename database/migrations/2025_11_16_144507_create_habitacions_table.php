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
        Schema::create('habitaciones', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 255);
            $table->string('tipo', 255);
            $table->decimal('precio_noche', 10, 2);
            $table->enum('estado', ['libre', 'ocupada', 'mantenimiento'])->default('libre');
            $table->timestamps();
            
            // Índice único para el número de habitación
            $table->unique('numero');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('habitaciones');
    }
};