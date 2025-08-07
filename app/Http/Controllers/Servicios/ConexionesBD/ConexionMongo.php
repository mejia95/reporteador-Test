<?php   
namespace App\Http\Controllers\Servicios\ConexionesBD;

use App\Http\Controllers\Servicios\Interfaces\ConexionDBInterface;
use Log;
class ConexionMongo implements ConexionDBInterface
{
    public function conexion(string $host, string $puerto, string $usuario, string $password, string $database, string $conexion_remota):void
    {
        //
        Log::info("Conexion a mongo: ".$database);
        config(['database.connections.'.$conexion_remota=>[
            'driver' => 'mongodb',
            'dsn' =>  $host,
            'database'=>$database
        ]]);
    }
}