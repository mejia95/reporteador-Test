<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Repositorios\ConsultadeReportesRep;
use App\Http\Repositorios\ValoresParametrosRep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use DB;
class ConsultadeReportesController extends Controller
{
    
    private $reportes,$valoresRep;
    function __construct(ConsultadeReportesRep $ReportesRepositorio, ValoresParametrosRep $valoresRep){
        $this->reportes = $ReportesRepositorio;
        $this->valoresRep = $valoresRep;
    }

    public function internos(Request $request)
    {
        //
        $reportes = $this->reportes->obtener($request);
        return Inertia::render('Reportes/ListadeReportes', [
            'reportes'=>$reportes
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function parametro($p)
    {
        //
        $valores = $this->valoresRep->getDatosConexionParametro($p)->setTipoConexionConsulta()->ValoresEnParametro();
        return response()->json($valores);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function obtenerInformacionDelReporte(Request $request)
    {
        //
        

        try{
            Log::info("Aqui antes del repo");
           
            $reporte = DB::table('conf_reportes')
            ->join('conexiones_bds', 'conexiones_bds.id', '=', 'conf_reportes.id_conexion')
            ->join('drivers_conexion', 'drivers_conexion.id', '=', 'conexiones_bds.conexion_tipo')
            ->select(
                'conf_reportes.id',
                'conf_reportes.coleccion_principal',
                'conf_reportes.consulta_sql',
                'conexiones_bds.conexion_host',
                'conexiones_bds.conexion_puerto',
                'conexiones_bds.conexion_usuario',
                'conexiones_bds.conexion_password',
                'conexiones_bds.conexion_nombre_db',
                'drivers_conexion.etiqueta'
            )->where('conf_reportes.id',$request->reporte)->first();
            $query_data = $reporte->consulta_sql;
            return response()->json($this->reportes->RemplazarParametrosEnConsulta($request->parametros,$reporte,$query_data));

        }catch(\Throwable $e){
            return $e;
            return response()->json(['error'=>'Ha ocurrido un error al obtener la información del reporte, por favor intentelo más tarde. '.$e->getMessage()],404);
        }

        /*$query = DB::table('conf_reportes')->where('id',1)->first();
        $query_data = $query->consulta_sql;
        
        //$query = 'select * from usuarios where rol in ({{$ROL}})';
        return response()->json($this->reportes->RemplazarParametros($request->parametros,1,$query_data));*/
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
