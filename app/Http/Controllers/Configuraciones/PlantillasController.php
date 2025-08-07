<?php

namespace App\Http\Controllers\Configuraciones;

use App\Http\Controllers\Controller;
use App\Http\Requests\AlmacenarPlantillasRequest;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Repositorios\PlantillaReporteRep;
class PlantillasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AlmacenarPlantillasRequest $request, PlantillaReporteRep $PlantillasRepo)
    {
        //
        try{
            $path = $request->file('archivo')->store('plantillas');
            $datos_registrar = [
                'nombre_archivo'=> mb_convert_case($request->nombre_archivo, MB_CASE_UPPER, "UTF-8"),
                'ubicacion_archivo'=>$path,
                'plantilla_creada_por'=>1,
                'estado'=>1,
                'created_at'=>now(),
                'updated_at'=>now(),
            ];
            $registrar_plantilla = $PlantillasRepo->AgregarPlantilla($datos_registrar);
            if($registrar_plantilla!=1){
                return response()->json(['message' => 'Ocurrió un error al registrar la plantilla. Por favor, inténtalo de nuevo o contacta al administrador.'], 422);
            }
            return response()->json(['message' => 'La plantilla se ha registrado exitosamente y está disponible para su uso en los reportes.']);
        }catch(\Throwable $e){
            return response()->json(['message' => 'Ocurrió un error al registrar la plantilla. Por favor, inténtalo de nuevo o contacta al administrador.'], 422);
        }
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
