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
        Schema::create('conf_reporte_parametros_sistemas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_reporte')->constrained('conf_reporte_sistemas');
            $table->string('reporte_parametro_campo')->nullable();
            $table->integer('reporte_parametro_orden')->nullable();
            $table->string('reporte_parametro_valor')->nullable();
            $table->foreignId('reporte_creado_por')->constrained('usuarios');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conf_repor_param_sistemas');
    }
};
