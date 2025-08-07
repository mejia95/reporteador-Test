<?php

namespace App\Http\Controllers\Servicios\Factories;

use App\Http\Controllers\Servicios\Interfaces\ConexionDBInterface;
use App\Http\Controllers\Servicios\ConexionesBD\ConexionMysql;
use App\Http\Controllers\Servicios\ConexionesBD\ConexionMongo;

class ConexionDBFactory
{
    public static function tipoConexion(string $tipo): ConexionDBInterface{
        return match($tipo){
            'mysql' => new ConexionMysql(),
            'mongo' => new ConexionMongo(),
            default => throw new \Exception("Tipo de conexión no válido"),
        };
    }
}