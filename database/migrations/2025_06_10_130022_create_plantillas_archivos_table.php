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
        Schema::create('plantillas_archivos', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->string('nombre_archivo');
            $table->string('ubicacion_archivo');
            $table->string('estado')->default(1);  
            $table->foreignId('plantilla_creada_por')->constrained('usuarios');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plantillas_archivos');
    }
};
