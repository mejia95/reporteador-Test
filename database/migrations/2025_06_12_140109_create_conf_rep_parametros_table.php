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
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::create('conf_rep_parametros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_reporte')->constrained('conf_reportes');
                // $table->string('reporte_parametro_clave');
            $table->string('reporte_parametro_campo')->nullable();
            $table->integer('reporte_parametro_orden')->nullable();
            $table->tinyInteger('reporte_parametro_lista_valores')->nullable();
            $table->string('reporte_parametro_coleccion_valores')->nullable();
            $table->string('reporte_parametro_valor')->nullable();
            $table->foreignId('reporte_creado_por')->constrained('usuarios');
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
        Schema::dropIfExists('conf_rep_parametros');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};
