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
        Schema::create('perfiles_usuarios', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->foreignId('usuario_id')->constrained('usuarios');
            $table->foreignId('rol_id')->constrained('roles_usuario');
            $table->string('perfil_nombre', 255);
            $table->string('perfil_primer_apellido', 255);
            $table->string('perfil_segundo_apellido', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfiles_usuarios');
    }
};
