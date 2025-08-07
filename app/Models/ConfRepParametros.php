<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConfRepParametros extends Model
{
    use HasFactory;

    protected $table = 'conf_rep_parametros';

    protected $fillable = [
        'id',
        'reporte_parametro_clave',
        'reporte_parametro_campo',
        'reporte_parametro_orden',
        'reporte_parametro_valor',
        'reporte_creado_por',
        'created_at',
        'updated_at'
    ];


    public function usuario()
    {
        return $this->belongsTo(Usuarios::class, 'reporte_creado_por', 'id');
    }
}
