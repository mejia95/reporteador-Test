<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('conf_reporte_sistemas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_reporte_sistemas', 255)->unique()->null();
            $table->foreignId('id_conexion')->constrained('conexiones_bds');
            $table->integer('renglon_inicio')->comment('indica el numero de renglon de la plantilla que se usara para generar el reporte');
            $table->boolean('pintar_encabezado')->default(false)->comment('indica si se pintaran el encabezado de la tabla');
            $table->boolean('activo')->default(true)->comment('indica si el reporte esta activo');
            $table->foreignId('id_plantilla')->constrained('plantillas_archivos');
            $table->text('consulta_sql')->null();
            $table->foreignId('creado_por_usuario')->constrained('usuarios');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conf_repor_sistemas');
    }
};
