<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Perfiles_usuarios extends Model
{
    
    use HasFactory;

    protected $table = 'perfiles_usuarios';
    protected $fillable = [
        'id',
        'perfil_nombre',
        'perfil_primer_apellido',
        'perfil_segundo_apellido',
        'perfil_telefono',
        'perfil_correo',
        'usuario_id',
        'rol_id'
    ];
        

public function usuarios()
{
    return $this->hasMany(\App\Models\Usuarios::class, 'usuario_id', 'id');
}

}
