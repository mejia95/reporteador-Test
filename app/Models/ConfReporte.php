<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ConfReporte extends Model
{
    use HasFactory;
    protected $table = 'conf_reportes';

    protected $fillable = [
        'id',
        'id_conexion',
        'consulta_sql',
        'id_plantilla',
        'renglon_inicio',
        'pintar_encabezado',
        'alcance',
        'nombre_reporte',
        'creado_por_usuario',
        'coleccion_principal',
        'activo',
        'rol_id'
    ];

       public function conexion()
    {
        return $this->belongsTo(Conexiones_bds::class, 'id_conexion');
    }

       public function usuario_rol()
    {
        return $this->belongsTo(Perfiles_usuarios::class, 'rol_id', 'rol_id');
    }

    public function usuarios()
{
    return $this->belongsToMany(Usuarios::class, 'conf_reportes_usuarios', 'id_reporte', 'id_usuario');
}
}
