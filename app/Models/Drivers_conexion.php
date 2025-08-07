<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Drivers_conexion extends Model
{
    use HasFactory;
    //
    protected $table = 'drivers_conexion';

    protected $fillable = [
        'id',
        'etiqueta',
        'estado',
        'puerto_default',
    ];

    
}
