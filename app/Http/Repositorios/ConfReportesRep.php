<?php
namespace App\Http\Repositorios;
use Log;
class ConfReportesRep{


    public function SQLSanitizar($query,$es_parametro = false) {
        $query = preg_replace('/(--|#|\/\*.*?\*\/)/s', '', $query);
        //$query = str_replace(["'", '"'], ["\\'", '\\"'], $query);
        $query = str_replace(';', '', $query);
        $peligrosas = [
            'UNION', 'INSERT', 'UPDATE', 'DELETE', 'DROP', 'TRUNCATE', 'ALTER', 'CREATE', 'REPLACE', 'EXEC', 'SHOW', 'GRANT', 'REVOKE', 'INTO', 'LOAD', 'OUTFILE'
        ];
        foreach ($peligrosas as $palabra) {
            $query = preg_replace('/\\b' . $palabra . '\\b/i', '', $query);
        }
        $query = preg_replace('/\s+/', ' ', $query);
        // Reemplaza comas por #CM
        if($es_parametro){
            $query = str_replace(',', '#CM', $query);
        } 
        return trim($query);
    }

    public function NOSQLSanitizar($query,$es_parametro = false) {
        // Elimina comentarios tipo JS o PHP
        $query = preg_replace('/(\/\/.*|#.*|\/\*.*?\*\/)/s', '', $query);

        // Elimina operadores peligrosos (puedes agregar más si lo deseas)
        $peligrosos = [
             '$function', '$accumulator', '$mod', '$out', '$merge',  '$indexStats'
        ];
        foreach ($peligrosos as $op) {
            $query = preg_replace('/' . preg_quote($op, '/') . '/i', '', $query);
        }

        // Reemplaza comas por #CM
        if($es_parametro){
            $query = str_replace(',', '#CM', $query);
        } 
        

        // Elimina punto y coma
        $query = str_replace(';', '', $query);

        // Elimina saltos de línea, saltos de página y espacios en blanco redundantes
        $query = preg_replace('/[\r\n\f]+/', '', $query); // Reemplaza saltos de línea y de página por nada
        $query = preg_replace('/\s+/', '', $query); // Reemplaza múltiples espacios por nada

        return trim($query);
    }

    public function ConexionSQL($parametros){
        Log::info("Entra qui parametros SQL");
        $registros_incorrectos = 0;
        $parametros_validados = [];
        $parametros_validados = array_map(function($parametro)use (&$registros_incorrectos){
            if($parametro['lista_coleccion']){
                $registros_incorrectos++;
                $parametro['error'] = 1;
                $parametro['mensaje'] = 'Los valores proporcionados para el parámetro no corresponden a parámetros válidos para reportes SQL.';
            }
            return $parametro;
        },$parametros);
        return ['parametros'=>$parametros_validados,'incorrectos'=>$registros_incorrectos];
    }
    public function ConexionMongo($parametros){
        Log::info("Entra qui parametros");
        $registros_incorrectos = 0;
        $parametros_validados = [];
        $parametros_validados = array_map(function($parametro) use ($registros_incorrectos){
            if(!$parametro['lista_coleccion']){
                $registros_incorrectos++;
                $parametro['error'] = 1;
                $parametro['mensaje'] = 'Los valores proporcionados para el parámetro no corresponden a parámetros válidos para reportes MongoDB.';
            }
            return $parametro;
        },$parametros);
        return ['parametros'=>$parametros_validados,'incorrectos'=>$registros_incorrectos];
    }

    public function validarParametrosReporte($conexion,$parametros){
        switch ($conexion) {
            case 'mongo':
                return $this->ConexionMongo($parametros);
                break;
            
            default:
                return $this->ConexionSQL($parametros);
                break;
        }
    }
}