<?php
namespace App\Http\Repositorios;
use DB;
use Log;
use Illuminate\Support\Facades\Crypt;
use App\Http\Controllers\Servicios\Factories\ConexionDBFactory;

class ValoresParametrosRep {
    private $TablaReportes =  "conf_reportes";
    private $TablaUsuariosReportes =  "conf_repo_usuarios";
    private $TablaParametrosReportes =  "conf_rep_parametros";
    private $ConexionRemota = 'conexion_reporte';
    private $TipoConexion;
    private $InfoParametro = null;


    public function getDatosConexionParametro($parametro){

        $this->InfoParametro = DB::table("{$this->TablaParametrosReportes} as parametros")
        ->join($this->TablaReportes, "{$this->TablaReportes}.id", '=', 'parametros.id_reporte')
        ->join("conexiones_bds", "conexiones_bds.id", '=', "{$this->TablaReportes}.id_conexion")
        ->join("drivers_conexion", "drivers_conexion.id", '=', "conexiones_bds.conexion_tipo")
        ->where('parametros.id', $parametro)
        ->select('parametros.*', "{$this->TablaReportes}.*", "conexiones_bds.*", "drivers_conexion.etiqueta")
        ->first();

        return $this;
    }


    public function setTipoConexionConsulta(){


        $this->TipoConexion = $this->InfoParametro->etiqueta;
        $datos_conexion_reporte = $this->InfoParametro;
        
        $conexion = ConexionDBFactory::tipoConexion($this->TipoConexion);
         $conexion->conexion(
            $datos_conexion_reporte->conexion_host,
            $datos_conexion_reporte->conexion_puerto,
            $datos_conexion_reporte->conexion_usuario,
            $datos_conexion_reporte->conexion_password,
            $datos_conexion_reporte->conexion_nombre_db,
            $this->ConexionRemota
        );
        return $this;
    }

    public function ValoresEnParametro(){
        $tipo_conexion = $this->TipoConexion;
        switch($tipo_conexion){
            case 'mongo':
                return $this->ValoresNoSql();
                break;
            case 'mysql':
                return $this->ValoresMysql();
                break;
        }
    }
    


    private function ValoresNoSql(){

        // Realizar la consulta con los datos de  reporte_parametro_coleccion_valores, reporte_parametro_valor
        // para obtener los valores que se tienen que mostrar
       
        $coleccion_principal = $this->InfoParametro->reporte_parametro_coleccion_valores;
        $parametroClear = str_replace('#CM', ',', $this->InfoParametro->reporte_parametro_valor);
        $pipelineValor = eval('return ' . $parametroClear. ';');
        $ValoresParaelParametro =  DB::connection($this->ConexionRemota)->getMongoDB()->selectCollection($coleccion_principal)->aggregate($pipelineValor)->toArray();
        
        if (is_object($ValoresParaelParametro[0]) || is_array($ValoresParaelParametro[0])) {
            return array_map(function ($item) {
                return array_values((array)$item);
            }, $ValoresParaelParametro);
        }

        return $ValoresParaelParametro;
        //Regresa el resultado de la consulta-

    }
    private function ValoresMysql(){

        // Realizar la consulta con los datos de  reporte_parametro_coleccion_valores, reporte_parametro_valor
        // para obtener los valores que se tienen que mostrar
        $parametroClear = str_replace('#CM', ',', $this->InfoParametro->reporte_parametro_valor);
        $ValoresParaelParametro  = DB::connection($this->ConexionRemota)->select($parametroClear);
      
        return array_map(function ($item) {
            return array_values((array)$item);
        }, $ValoresParaelParametro);

        //Regresa el resultado de la consulta-

    }

    

}