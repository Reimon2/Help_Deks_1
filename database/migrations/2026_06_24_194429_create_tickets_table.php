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
        // Luego se crea la tabla de tickets (La que ya tenías abajo)
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('correo');
            $table->string('departamento');
            $table->enum('categoria', ['Hardware', 'Software']);
            $table->string('titulo');
            $table->text('descripcion');
            $table->string('estado')->default('Abierto'); 
            // También necesitaremos la columna técnico si más adelante la vas a usar
            $table->string('tecnico')->default('Por Asignar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('users');
    }
};