<?php
namespace App\Http\Controllers\Servicios\ConexionesBD;

use App\Http\Controllers\Servicios\Interfaces\ConexionDBInterface;
use Illuminate\Support\Facades\Crypt;

class ConexionMysql implements ConexionDBInterface
{
    public function conexion(string $host, string $puerto, string $usuario, string $password, string $database,string $conexion_remota):void
    {
        //
        config(['database.connections.'.$conexion_remota=>[
            'driver' =>'mysql',
            'host' => $host,
            'port' => $puerto,
            'database' => $database,
            'username' => $usuario,
            'password' => Crypt::decryptString($password),
            'charset' => 'utf8mb4',
            'prefix' => '',
        ]]);
    }
}