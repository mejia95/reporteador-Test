<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use \Illuminate\Database\Eloquent\Factories\HasFactory;

class Conexiones_bds extends Model
{
    //
use HasFactory, Notifiable;
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'conexion_tipo',
        'conexion_creada_usuario',
        'conexion_nombre',
        'conexion_host',
        'conexion_puerto',
        'conexion_password',
        'conexion_usuario',
        'conexion_nombre_db',
        'conexion_estado',
    ];

public function usuario()
{
    return $this->belongsTo(\App\Models\Usuarios::class, 'conexion_creada_usuario', 'id');
}

public function driver()
{
    return $this->belongsTo(\App\Models\Drivers_conexion::class, 'conexion_tipo', 'id');
}

// public function scopefiltrobase_datos($query, $base_datos)
// {
//     return $query->where('conexion_nombre_db', 'like', '%' . $base_datos . '%');

// }
}

