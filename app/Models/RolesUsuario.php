<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class RolesUsuario extends Model
{
    use HasFactory;
    protected $table='roles_usuario';
    protected $fillable=[
        'id',
        'etiqueta',
        'created_at',
        'updated_at'
    ];

    public function usuarios()
    {
        return $this->hasMany(Usuarios::class, 'rol_id', 'id');
    }
}
