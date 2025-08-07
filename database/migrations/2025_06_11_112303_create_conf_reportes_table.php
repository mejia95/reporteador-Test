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
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::create('conf_reportes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_reporte', 255)->unique()->nullable();
            $table->string('coleccion_principal', 255)->nullable();
            $table->foreignId('id_conexion')->constrained('conexiones_bds');
            $table->integer('renglon_inicio')->comment('indica el numero de renglon de la plantilla que se usara para generar el reporte');
            $table->boolean('pintar_encabezado')->default(false)->comment('indica si se pintaran el encabezado de la tabla');
            $table->boolean('activo')->default(true)->comment('indica si el reporte esta activo');
            $table->foreignId('id_plantilla')->constrained('plantillas_archivos');
            $table->text('consulta_sql')->nullable();
            $table->foreignId('creado_por_usuario')->constrained('usuarios');
            $table->timestamps();   
        });
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::dropIfExists('conf_reportes');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};
