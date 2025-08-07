<?php
namespace App\Http\Repositorios;
use App\Models\PlantillasArchivo;
use App\Models\Perfiles_usuarios;
use Log;
class CatalogosRep{

    public function todasPlantillasDisponibles(){
        return $plantillas = PlantillasArchivo::select('id', 'nombre_archivo')->get();

    }
    public function todasUsuariosReporteador(){
        return $usuarios = Perfiles_usuarios::select('id', 'usuario_id', 'perfil_nombre', 'perfil_primer_apellido', 'perfil_segundo_apellido')
                ->orderBy('perfil_nombre', 'asc')
                ->get();

    }
}