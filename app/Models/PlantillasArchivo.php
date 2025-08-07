<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class PlantillasArchivo extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'nombre_archivo',
        'ubicacion_archivo',
        'estado',
        'plantilla_creada_por'

    ];

}
