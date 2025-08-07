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
        Schema::create('conexiones_bds', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->foreignId('conexion_tipo')->constrained('drivers_conexion');
            $table->foreignId('conexion_creada_usuario')->constrained('usuarios');
            $table->string('conexion_nombre', 255);
            $table->string('conexion_host', 255);
            $table->string('conexion_puerto', 255)->nullable();
            $table->string('conexion_usuario', 255);
            $table->string('conexion_password', 255);
            $table->string('conexion_nombre_db', 255);
            $table->boolean('conexion_estado')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conexiones_bds');
    }
};
