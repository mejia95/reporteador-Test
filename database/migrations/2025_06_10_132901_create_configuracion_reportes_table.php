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
        Schema::create('configuracion_reportes', function (Blueprint $table) {
            $table->id();
            // Siguiendo la convención de Laravel para claves foráneas
            $table->foreignId('conexiones_nombre_db')->constrained('conexiones_dbs');
            // Corregido nullable()
            $table->text('consulta_sql')->nullable();
            $table->string('plantilla_reporte');
            // Cambiado a integer y nombre más descriptivo
            $table->integer('renglon_inicio')->comment('indica el numero de renglon de la plantilla que se usara para generar el reporte');
            // Nombre descriptivo para el booleano de encabezado
            $table->boolean('pintar_encabezado')->default(false)->comment('indica si se pintaran el encabezado de la tabla');
            // Cambiado a boolean según tu solicitud (0: Todos, 1: Usuarios)
            $table->boolean('alcance')->default(false)->comment('0: Todos, 1: Usuarios - indica el alcance');
            $table->string('nombre_reporte')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuracion_reportes');
    }
};
