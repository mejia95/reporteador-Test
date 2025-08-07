<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuarios extends Authenticatable
{
    use HasFactory,Notifiable;

    protected $table = 'usuarios';  
    protected $primaryKey = 'id';  

    // public $timestamps = false;  // si no usas created_at / updated_at

    protected $fillable = [
        'usuario_id',
        'usuario',
        'usuario_correo',  
        'password',
        'estado',
     
    ];

    protected $hidden = [
        'password',  // aunque no lo uses, Laravel lo requiere internamente
    ];

    /**
     * Sobrescribimos para que Laravel use 'usuario_correo' como identificador.
     */
    public function getAuthIdentifierName()
    {
        // return 'usuario_correo';
        return 'id';
    }

    /**
     * Sobrescribimos para que no valide contraseña.
     */
    public function getAuthPassword()
    {
        return '';  // o null, según prefieras
    }
public function perfil()
{
    return $this->hasOne(\App\Models\Perfiles_usuarios::class, 'usuario_id', 'id');
}

}
