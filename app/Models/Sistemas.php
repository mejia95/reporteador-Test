<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Sistemas extends Model
{
use HasFactory;
    protected $table='sistemas';
protected $fillable=[
    'id',
    'nombre_sistema',
    'host_sistema',
    'creado_por',
    'estado_sistema',
    'tabla_de_correos',
];

public function sistema(){
    return $this->belongsTo(Conexiones_bds::class,'nombre_sistema');
}

}
