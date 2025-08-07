<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfiguracionReporte extends Model
{
    use HasFactory;

    // Define the table name if it doesn't follow Laravel's plural convention
    protected $table = 'configuracion_reportes';

    // Specify which attributes are mass assignable
    protected $fillable = [
        'conexiones_nombre_db',
        'consulta_sql',
        'plantilla_reporte',
        'renglon_inicio',
        'pintar_encabezado',
        'alcance',
        'nombre_reporte',
    ];

    // Define relationships if any (e.g., to Conexiones_bds)
    public function conexionBd()
    {
        return $this->belongsTo(Conexiones_bds::class, 'conexiones_nombre_db');
    }
}
