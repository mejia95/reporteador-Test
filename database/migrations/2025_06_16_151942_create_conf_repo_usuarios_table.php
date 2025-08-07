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
        Schema::create('conf_repo_usuarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_reporte')->constrained('conf_reportes');              
            $table->foreignId('id_usuario')->nullable()->constrained('usuarios');
            $table->foreignId('id_sistema_permitido')->nullable()->constrained('sistemas');
            $table->string('correo_permitido')->nullable()->index();
            $table->boolean('alcance')->default(0)->comment('0: Todos, 1: Usuarios - indica el alcance');

            $table->timestamps();
        });
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conf_repo_usuarios');
    }
};
