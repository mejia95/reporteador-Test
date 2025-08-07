<?php
namespace App\Http\Controllers\Servicios\Interfaces;

interface ConexionDBInterface
{
    public function conexion(string $host, string $puerto, string $usuario, string $password, string $database,string $conexion_remota):void;
}