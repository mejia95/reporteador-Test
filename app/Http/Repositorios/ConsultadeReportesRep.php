<?php
namespace App\Http\Repositorios;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Log;
use App\Http\Controllers\Servicios\Factories\ConexionDBFactory;


class ConsultadeReportesRep
{
    private $conexionRemota = 'conexion_reporte';
    private $conexionRemota2 = 'conexion_reporte';
    private $TipodeConsulta = 'internos';
    private $TablaReportes = 'conf_reportes';
    private $TablaUsuariosReportes = 'conf_repo_usuarios';
    private $TablaParametrosReportes = 'conf_rep_parametros';
    public $ReportesDisponibles = [];

    public function setupDynamicConnection(int $id_conexion, string $connectionName)
    {
        try {
            $conexion_bd = \App\Models\Conexiones_bds::join('drivers_conexion', 'conexiones_bds.conexion_tipo', '=', 'drivers_conexion.id')
                ->where('conexiones_bds.id', $id_conexion)
                ->select('conexiones_bds.*', 'drivers_conexion.etiqueta as driver')
                ->first();

            if (!$conexion_bd) {
                Log::error("Configuración de conexión dinámica fallida: No se encontró la conexión con ID: {$id_conexion}");
                return null;
            }

            $driver = strtolower($conexion_bd->driver);
            $config = [
                'driver' => $driver,
                'host' => $conexion_bd->conexion_host,
                'port' => $conexion_bd->conexion_puerto,
                'database' => $conexion_bd->conexion_nombre_db,
                'username' => $conexion_bd->conexion_usuario,
                'password' => Crypt::decryptString($conexion_bd->conexion_password),
                'charset' => 'utf8mb4',
                'prefix' => '',
            ];

            switch ($driver) {
                case 'mongodb':
                    $config = [
                        'driver' => 'mongodb',
                        'dsn' => $conexion_bd->conexion_host,  
                        'database' => $conexion_bd->conexion_nombre_db
                    ];
                    break;
                case 'oracle':
                    $config['tns'] = "(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(HOST={$conexion_bd->conexion_host})(PORT={$conexion_bd->conexion_puerto}))(CONNECT_DATA=(SERVICE_NAME={$conexion_bd->conexion_nombre_db})))";
                    $config['charset'] = 'AL32UTF8';
                    unset($config['host'], $config['port'], $config['database']);
                    break;
            }

            Config::set("database.connections.{$connectionName}", $config);
            DB::purge($connectionName);

            return DB::connection($connectionName);
        } catch (\Exception $e) {
            Log::error("Error al configurar la conexión dinámica ID {$id_conexion}: " . $e->getMessage());
            return null;
        }
    }


    public function ObtenerArreglodeParametros($parametros)
    {
        $resultado = [];
        if (!$parametros) {
            return $resultado;
        }

        // Elimina todos los saltos de línea, retorno de carro, tabs y espacios en blanco
        $parametros = preg_replace('/\s+/', '', $parametros);
        $parametros = trim($parametros);

        // Divide por coma para obtener cada parámetro
        $parametrosArray = explode(',', $parametros);

        foreach ($parametrosArray as $parametroStr) {
            // Elimina posibles espacios y comillas
            $parametroStr = trim($parametroStr, " '");
            // Divide por | para separar id y orden
            $partes = explode('|', $parametroStr);
            $parametro = [];
            foreach ($partes as $parte) {
                // Divide por : para obtener clave y valor
                $kv = explode(':', $parte, 2);
                if (count($kv) === 2) {
                    $clave = trim($kv[0], " '");
                    $valor = trim(str_replace('#CM', ',', $kv[1]), "'");
                    $parametro[$clave] = $valor != 'NA' ? $valor : null;
                }
            }
            if (!empty($parametro)) {
                $resultado[] = $parametro;
            }
        }
        return $resultado;
    }

    public function obtener($request)
    {
        $tabla_reportes = $this->TablaReportes;
        $tabla_usuarios_reportes = $this->TablaUsuariosReportes;
        $tabla_parametros_reportes = $this->TablaParametrosReportes;
        $lista_reportes = DB::table("$tabla_usuarios_reportes as reportes")
            ->join($tabla_reportes, "$tabla_reportes.id", '=', 'reportes.id_reporte')
            ->leftJoin("$tabla_parametros_reportes", "$tabla_parametros_reportes.id_reporte", '=', "$tabla_reportes.id")
            ->selectRaw('
            reportes.id_reporte as rid,
            reportes.created_at as rfecha,
            nombre_reporte,
            conf_reportes.activo,
            (
                SELECT GROUP_CONCAT(CONCAT("\'pid\':",id,"|\'etiqueta\':", IFNULL(reporte_parametro_campo,"NA"), "|\'orden\':", IFNULL(reporte_parametro_orden,"NA"),"|\'lista\':",IF(reporte_parametro_valor IS NOT NULL AND reporte_parametro_valor != \'\', 1, 0)) order by parametro.reporte_parametro_orden asc )
                FROM conf_rep_parametros parametro
                WHERE parametro.id_reporte = reportes.id_reporte
            ) AS parametros
        ')
            ->where(function ($query) {
                $query
                    ->where('alcance', 0)
                    ->orWhere('id_usuario', 3);
            })
            ->groupBy('rid','rfecha')
            ->paginate(10, ['*'], 'pagina', $request->page);

        if ($lista_reportes->count() > 0) {
            foreach ($lista_reportes as $reporte) {
                $this->ReportesDisponibles[] = [
                    'id' => $reporte->rid,
                    'nombre' => $reporte->nombre_reporte,
                    'creado_fecha' => $reporte->rfecha,
                    'parametros' => $this->ObtenerArreglodeParametros($reporte->parametros)
                    // 'parametros'=>json_decode(json_encode(explode(",",$reporte->parametros)),true)
                ];
            }
        }

        return $this->ReportesDisponibles;
    }

 

    public function RemplazarParametrosEnConsulta($parametros,$reporte,$consulta_reporte){
        foreach ($parametros as $parametro => $valor) {
            if (is_array($valor)) {
                $implode_valor = implode(',', $valor);
            } else {
               $implode_valor = $valor;
            }

            

            $parametro_data = DB::connection('mysql')->table('conf_rep_parametros')->where('id_reporte', $reporte->id)->where('id', $parametro)->first();
            $consulta_reporte_c = str_replace('{{$' . $parametro_data->reporte_parametro_campo . '}}', $implode_valor, $consulta_reporte);
            $consulta_reporte = $consulta_reporte_c;
        }  
        

        return match($reporte->etiqueta){
            'mysql' => $this->ConsultaSQL($reporte->etiqueta,$reporte,$consulta_reporte_c),
            'mongo' => $this->ConsultaMongo($reporte->etiqueta,$reporte,$consulta_reporte_c),
            default => throw new \Exception("Tipo de conexión no válido"),
        };

    }

    private function ConsultaSQL($tipo,$datos_reporte,$consulta){
        try{
            $conexion = ConexionDBFactory::tipoConexion($tipo);
            $conexion->conexion(
                $datos_reporte->conexion_host,
                $datos_reporte->conexion_puerto,
                $datos_reporte->conexion_usuario,
                $datos_reporte->conexion_password,
                $datos_reporte->conexion_nombre_db,
                'conexion_reporte'
            );
            //return $this;
            return DB::connection('conexion_reporte')->select($consulta);
        }catch(\Throwable $e){
            return response()->json(['error'=>'Error al ejecutar la consulta del reporte. Verifica que los parámetros sean correctos y que la conexión a la base de datos esté disponible. Detalles: '.$e->getMessage()],404);
        }
        
    }
    private function ConsultaMongo($tipo,$datos_reporte,$consulta){
        try{
            $conexion = ConexionDBFactory::tipoConexion($tipo);
            $conexion->conexion(
                $datos_reporte->conexion_host,
                $datos_reporte->conexion_puerto,
                $datos_reporte->conexion_usuario,
                $datos_reporte->conexion_password,
                $datos_reporte->conexion_nombre_db,
                'conexion_reporte'
            );
            $consulta_reporte_c = eval('return ' . $consulta. ';');
            return DB::connection('conexion_reporte')->getMongoDB()->selectCollection($datos_reporte->coleccion_principal)->aggregate($consulta_reporte_c)->toArray();
        }catch(\Throwable $e){
             return response()->json(['error'=>'Error al ejecutar la consulta del reporte. Verifica que los parámetros sean correctos y que la conexión a la base de datos esté disponible. Detalles: '.$e->getMessage()],404);
        }
        
        //return DB::connection('conexion_reporte')->select($consulta);
    }
}
