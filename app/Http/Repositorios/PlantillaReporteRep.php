<?php

namespace App\Http\Repositorios;
use App\Models\PlantillasArchivo;
class PlantillaReporteRep{

    private $plantillas, $limite, $pagina;
    function __construct(PlantillasArchivo $plantillas){
        $this->plantillas = $plantillas;
    }

    public function obtener(){
        $CatPlantillas = $this->plantillas->get(['id','nombre_archivo']);
        return $CatPlantillas;
    }

    public function AgregarPlantilla($datos_plantilla){
        try{
            if(sizeof($datos_plantilla)<1){
                return 0;
            }
            $plantillas = $this->plantillas;
            $plantillas->insert($datos_plantilla);
            return 1;
        }catch(\Throwable $e){
            Log::info("PlantillaReporteRep-No se pudo insertar la informacion en el modelo: ".$e->getMessage());
            return 0;
        }
    }
}