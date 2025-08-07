<?php

namespace App\Http\Controllers\Configuraciones;

use App\Http\Controllers\Controller;
use App\Http\Repositorios\ConfReportesRep;
use App\Http\Repositorios\ConsultadeReportesRep;
use App\Models\Conexiones_bds;
use App\Models\ConfReporte;
use App\Models\ConfRepParametros;
use App\Models\Perfiles_usuarios;
use App\Models\PlantillasArchivo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Inertia\Inertia;

// use App\Http\Controllers\Controller;
// use App\Models\ConfReporte;
// use App\Models\ConfRepParametros;
// use App\Models\PlantillasArchivo;
// use App\Models\Usuarios;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Crypt;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Facades\Validator;
// use Illuminate\Support\Str;
// use Inertia\Inertia;
// use Illuminate\Support\Facades\Auth;
class ConfReportesController extends Controller
{
    private $confReportesRepo, $consultaRepRpo;
    public function __construct(ConfReportesRep $confReportesRepo, ConsultadeReportesRep $consultaRepRpo){
        $this->confReportesRepo = $confReportesRepo;
        $this->consultaRepRpo = $consultaRepRpo;
    }
    public function index(Request $request)
    {
        try {
            $ordenarPor = $request->ordenarPor ?? 'cf_rep.id';
            $orden = $request->orden ?? 'desc';
            $reportes = DB::table('conf_reportes as cf_rep')
            ->select([
                DB::raw('MAX(cf_us.alcance) as alcance'),
                'cf_rep.created_at',
                'cf_rep.id',
                'cf_rep.nombre_reporte',
                'cx_bds.conexion_nombre_db as conexion_nombre',
                'dr.etiqueta',
                DB::raw("CONCAT(
                    COALESCE(pf_us.perfil_nombre, ''), ' ',
                    COALESCE(pf_us.perfil_primer_apellido, ''), ' ',
                    COALESCE(pf_us.perfil_segundo_apellido, '')
                ) as autor"),
            ])
            ->join('conf_repo_usuarios as cf_us', 'cf_us.id_reporte', '=', 'cf_rep.id')
            ->join('conexiones_bds as cx_bds', 'cx_bds.id', '=', 'cf_rep.id_conexion')
            ->join('usuarios as us', 'us.id', '=', 'cf_rep.creado_por_usuario')
            ->join('perfiles_usuarios as pf_us', 'us.id', '=', 'pf_us.usuario_id')
            ->join('drivers_conexion as dr', 'dr.id', '=', 'cx_bds.conexion_tipo')
            ->groupBy(
                'cf_rep.id',
                'cf_rep.created_at',
                'cf_rep.nombre_reporte',
                'cx_bds.conexion_nombre_db',
                'dr.etiqueta',
                'pf_us.perfil_nombre',
                'pf_us.perfil_primer_apellido',
                'pf_us.perfil_segundo_apellido'
            );
            
            if($request->busqueda){
                $reportes =  $reportes->orWhere('nombre_reporte','like',"%$request->busqueda%")
                                        ->orWhere('conexion_nombre_db','like',"%$request->busqueda%")
                                        ->orWhereRaw('CONCAT(COALESCE(perfil_nombre,"")," ",COALESCE(perfil_primer_apellido,"")," ",COALESCE(perfil_segundo_apellido,"")) LIKE ?', ['%' . $request->busqueda . '%'])
                                        ->orWhere('cf_rep.id',(int)$request->busqueda)
                                        ->orWhere('etiqueta','like',"%$request->busqueda%");
            }

            $reportes=$reportes->orderBy($ordenarPor,$orden)->paginate(10);

            $reportesFormateados = $reportes->through(function ($reporte) {
                return [
                    'id' => $reporte->id,
                    'id_encriptado' => Crypt::encryptString($reporte->id),
                    'nombre_reporte' => $reporte->nombre_reporte,
                    'autor'=>$reporte->autor,
                    'conexion_tipo'=>$reporte->etiqueta,
                    'conexion_nombre' => $reporte->conexion_nombre ?? '',
                    'alcance_texto' => $reporte->alcance == 1 ? 'Usuarios' : 'Todos',
                    'created_at' => date('d/m/Y H:i',strtotime($reporte->created_at)),
                ];
            });

            // return Inertia::render('Configuraciones/Configuraciones', [
            return Inertia::render('Configuraciones/Reportes/ListadeReportes', [
                'reportes' => $reportesFormateados,
                'busqueda'=>$request->busqueda ?? null,
            ]);
        } catch (\Exception $e) {
            return $e;
            Log::info("Error");
            Log::info($e);
            return back()->withErrors(['error' => 'Hubo un problema al cargar los reportes.']);
        }
    }

    public function create()
    {
        $lista_conexiones = Conexiones_bds::select('conexiones_bds.id', 'conexion_nombre', 'conexion_nombre_db','conexion_tipo','etiqueta')->join('drivers_conexion','drivers_conexion.id','conexion_tipo')->get();
        $plantillas = PlantillasArchivo::all();
        $usuarios = Perfiles_usuarios::select('id', 'usuario_id', 'perfil_nombre', 'perfil_primer_apellido', 'perfil_segundo_apellido')->orderBy('perfil_nombre', 'asc')->get();
        return Inertia::render('Configuraciones/Reportes/CrearReporte', [
            // return Inertia::render('Configuraciones/Prueba', [
            'lista_conexiones' => $lista_conexiones,
            'usuarios' => $usuarios,
            'plantillas' => $plantillas,
        ]);
    }

    public function store(Request $request)
    {
        // return "si";

        try {
            $validator = Validator::make($request->all(), [
                'conexion' => 'required|exists:conexiones_bds,id',
                'coleccion_principal' => ['bail', 'required_if:tipo_conexion,mongo' ,'max:255', 'regex:/^[a-zA-Z0-9_]+$/','nullable'],
                'consulta' => [
                    'required',
                    'string',
                    'regex:/^(SELECT\s+.+\s+FROM\s+.+)|(^\[.*\$.*\])/is'
                    //'regex:/^SELECT\s+([a-zA-Z0-9_*,\s]+)\s+FROM\s+([a-zA-Z0-9_]+)(?:\s+WHERE\s+([a-zA-Z0-9_=\s\'\"<>!]+))?/is'
                ],
                'nombre_archivo' => 'string|max:255|unique:plantillas_archivos,nombre_archivo',
                'archivo' => 'nullable|file|mimes:xlsx,xls',
                'plantilla_existente_id' => 'nullable|exists:plantillas_archivos,id',
                'renglon' => 'required|integer|min:1|numeric',
                'alcance' => 'required|boolean',
                'titulo' => 'required|string|max:255|unique:conf_reportes,nombre_reporte|regex:/^[\p{L}\p{N}\s\-\_\(\)]+$/u',
                'usuarios' => 'nullable|array',
                'usuarios.*' => 'exists:usuarios,id',
                'parametros_adicionales' => 'required|array',
                'parametros_adicionales.*.nombre' => 'required|string|max:255',
                'parametros_adicionales.*.valor' => 'nullable|string',
                'parametros_adicionales.*.orden' => 'nullable|integer|min:1',
            ], [
                'conexion.required' => 'Debe seleccionar una conexión registrada de la lista de conexiones.',
                'conexion.exists' => 'La conexión seleccionada no es válida o no está disponible.',
                'consulta.required' => 'Debe proporcionar una estructura válida para la consulta.',
                'consulta.regex' => 'La consulta debe ser una sentencia SELECT SQL válida (por ejemplo: SELECT ... FROM ...) o un pipeline de MongoDB (ejemplo: [ ["$project"=> ...] ])',
                'archivo.required' => 'Debe escoger un archivo de plantilla',
                'archivo.file' => 'Debe subir un archivo válido tipo Excel',
                'archivo.mimes' => 'El archivo debe ser de tipo Excel (xlsx, xls)',
                'renglon.required' => 'Debe indicar el número de renglón de inicio',
                'renglon.integer' => 'El renglón debe ser un número entero',
                'renglon.min' => 'El renglón debe ser mayor o igual a 1',
                'renglon.numeric' => 'El renglón debe ser numérico',
                'alcance.required' => 'Debe especificar el alcance del reporte ya sea para todos los usuarios o usuarios especificos',
                'alcance.boolean' => 'El valor de alcance debe ser verdadero o falso',
                'titulo.required' => 'Debe indicar un nombre para el reporte',
                'titulo.string' => 'El nombre del reporte debe ser una cadena de texto',
                'titulo.max' => 'El nombre del reporte no debe exceder los 255 caracteres',
                'titulo.unique' => 'El nombre del reporte ya existe',
                'titulo.regex' => 'El nombre del reporte solo puede contener letras y números y sin espacios en blanco',
                'consulta.regex' => 'La consulta debe ser una sentencia SELECT SQL válida (por ejemplo: SELECT ... FROM ...) o un pipeline de MongoDB (ejemplo: [ [\'$project\'=> ...] ])',
                'nombre_archivo.required' => 'Debe indicar el nombre del archivo de la plantilla',
                'nombre_archivo.string' => 'Solo puede contener letras el nombre del archivo',
                'nombre_archivo.max' => 'El nombre del aarchivo no debe ser mayor a 255 caracteres',
                'nombre_archivo.unique' => 'El nombre del archivo ya existe',
                'parametros_adicionales.required' => 'Debes agregar al menos un parametro para la generación del reporte',
                'parametros_adicionales.array' => 'Los parametros adicionales deben ser un arreglo',
                'parametros_adicionales.*.nombre.required' => 'El nombre del parametro es obligatorio',
                'parametros_adicionales.*.nombre.string' => 'El nombre del parametro debe de ser solo texto',
                'parametros_adicionales.*.nombre.max' => 'El nombre del parametro no debe ser mayor a 255 caracteres',
                'parametros_adicionales.*.valor.nullable' => 'el valor del parametro es opcional',
                'parametros_adicionales.*.valor.string' => 'El valor del parametro debe ser una cadena de texto',
                'parametros_adicionales.*.orden.integer' => 'El orden del parametro debe ser un numero entero',
                'parametros_adicionales.*.orden.min' => 'El orden del parametro debe ser mayor o igual a 1',
                'coleccion_principal.required_if' => 'El campo colección principal es obligatorio cuando el tipo de conexión es MongoDB.',
                'coleccion_principal.regex' => 'La colección principal solo puede contener letras, números y guiones bajos.',
                'coleccion_principal.max' => 'La colección principal no debe exceder los 255 caracteres.',
            ]);

            if ($validator->fails()) {
                $mensaje = $validator->errors();
                return response()->json(['message' => $mensaje->first()], 422);
            }

            $parametros_incorrectos = $this->confReportesRepo->validarParametrosReporte($request->tipo_conexion,$request->parametros_adicionales); 
            if($parametros_incorrectos['incorrectos']>0){
                return response()->json(['message'=>'Algunos de los parámetros proporcionados no son válidos para la generación del reporte.'],401);
            }

            // Procesar plantilla
            $plantilla_id = null;
            if ($request->hasFile('archivo')) {
                $path = $request->file('archivo')->store('plantillas', 'public');
                $plantilla = PlantillasArchivo::create([
                    'ubicacion_archivo' => $path,
                    'nombre_archivo' => $request->nombre_archivo,  /* ?? $request->file('archivo')->getClientOriginalName() */
                    'plantilla_creada_por' => auth()->id() ?? 1,
                ]);
                $plantilla_id = $plantilla->id;
            }

            if (!$plantilla_id && $request->plantilla_existente_id) {
                $plantilla_id = $request->plantilla_existente_id;
            }

            if (!$plantilla_id) {
                return response()->json(['error' => 'Debe subir una plantilla o seleccionar una existente.'], 422);
            }

            if (Auth::check()) {
                Log::info('Usuario autenticado: ' . auth()->id());
            } else {
                Log::warning('No hay usuario autenticado');
            }
            // Crear reporte
            Log::info("Que traes en  request->coleccion_principal");
            Log::info( $request->coleccion_principal );
            $consulta_limpia = str_replace(["'", '"'], "'", trim($request->consulta));
            
            $reporte = ConfReporte::create([
                'id_conexion' => $request->conexion,
                'consulta_sql' => $consulta_limpia,
                'id_plantilla' => $plantilla_id,
                'renglon_inicio' => $request->renglon,
                'pintar_encabezado' => $request->titulos_columnas ?? false,
                'nombre_reporte' => $request->titulo,
                'coleccion_principal' => $request->tipo_conexion == 'mongo' ? $request->coleccion_principal : null,
                'creado_por_usuario' => auth()->id() ?? 1,
            ]);

            // gurdar alcance
            if ($request->alcance == 0) {
                DB::table('conf_repo_usuarios')->insert([
                    'id_reporte' => $reporte->id,
                    'alcance' => 0,  // Alcance para todos los usuarios
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Usuarios
            if ($request->alcance == 1 && $request->p_usuarios) {
                foreach ($request->p_usuarios as $usuario_id) {
                    DB::table('conf_repo_usuarios')->insert([
                        'id_reporte' => $reporte->id,
                        'id_usuario' => $usuario_id,
                        'alcance' => 1,  // Alcance para usuarios específicos
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // parametros adicionales
            if ($request->has('parametros_adicionales')) {
                foreach ($request->parametros_adicionales as $parametro) {
                    // $clave = $this->generarClaveParametroPorReporte($reporte->id);

                    DB::table('conf_rep_parametros')->insert([
                        'id_reporte' => $reporte->id,
                        // 'reporte_parametro_clave' => $reporte->id,
                        'reporte_parametro_campo' => Str::upper($parametro['nombre']),
                        'reporte_parametro_orden' => $parametro['orden'],
                        'reporte_parametro_lista_valores' => $parametro['lista'],
                        'reporte_parametro_coleccion_valores' => $parametro['lista_coleccion'],
                        'reporte_parametro_valor' => $parametro['valor'],
                        'reporte_creado_por' => auth()->id() ?? 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            $reporte->id_encriptado = Crypt::encryptString($reporte->id);

            return response()->json([
                'message' => 'Reporte configurado exitosamente!',
                'reporte' => $reporte
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Ocurrió un error al guardar el reporte.',
                'exception' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function edit($id_encriptado)
    {
        
       // $this->consultaRepRpo->ObtenerArreglodeParametros($parametros);

        try{
            $lista_conexiones = Conexiones_bds::select('conexiones_bds.id', 'conexion_nombre', 'conexion_nombre_db','conexion_tipo','etiqueta')->join('drivers_conexion','drivers_conexion.id','conexion_tipo')->get();
            $id = Crypt::decryptString($id_encriptado);
            $reporte = DB::table('conf_reportes as cf')
            ->join('conexiones_bds as cnx', 'cnx.id', '=', 'cf.id_conexion')
            ->join('drivers_conexion as drv', 'drv.id', '=', 'cnx.conexion_tipo')
            ->join('conf_repo_usuarios as cnf_u', 'cnf_u.id_reporte', '=', 'cf.id')
            ->leftJoin('conf_rep_parametros as rep_par', 'rep_par.id_reporte', '=', 'cf.id')
            ->where('cf.id', $id)
            ->groupBy('cf.id')
            ->select([
                'cf.id',
                'cf.nombre_reporte',
                'cf.coleccion_principal',
                'cf.id_plantilla',
                'cf.renglon_inicio',
                'cf.consulta_sql',
                'cf.pintar_encabezado',
                'cf.id_conexion as ConexionReporte',
                'drv.etiqueta as TipoConexionReporte',
                DB::raw('(SELECT alcance FROM conf_repo_usuarios WHERE id_reporte = cf.id LIMIT 1) as alcance'),
                DB::raw('GROUP_CONCAT(cnf_u.id_usuario) as usuarios_permitidos'),
                DB::raw("(
                    SELECT GROUP_CONCAT(
                        CONCAT(
                            '\'pid\':', id, 
                            '|\'nombre\':', IFNULL(reporte_parametro_campo, 'NA'), 
                            '|\'orden\':', IFNULL(reporte_parametro_orden, 'NA'),
                            '|\'valor\':', IFNULL(reporte_parametro_valor, 'NA'),
                            '|\'lista_coleccion\':', IFNULL(reporte_parametro_coleccion_valores, 'NA'),
                            '|\'lista\':', IF(reporte_parametro_valor IS NOT NULL AND reporte_parametro_valor != '', 1, 0)
                        ) ORDER BY parametro.reporte_parametro_orden ASC
                    )
                    FROM conf_rep_parametros parametro
                    WHERE parametro.id_reporte = cf.id
                ) as parametros")
            ])
            ->first();
            //return $reporte->parametros;
            $parametros =  $this->consultaRepRpo->ObtenerArreglodeParametros($reporte->parametros);
            $usuarios_seleccionados = $reporte->usuarios_permitidos ? explode(",",$reporte->usuarios_permitidos):null;
            $usuarios_seleccionados_clear = $usuarios_seleccionados ? array_map(function($valor){
                return intval($valor);
            },$usuarios_seleccionados) : null;
           return Inertia::render('Configuraciones/Reportes/ModificarReporte', [
                'reporte' => $reporte,
                'rid'=>$id_encriptado,
                'parametros_reporte' => $parametros,
                'lista_conexiones' => $lista_conexiones,
                'usuarios_seleccionados' => $usuarios_seleccionados_clear,
            ]);

        }catch(\Throwable $e){
            //return $e;
            return redirect()->back()->withErrors(['error' => 'Error al cargar la edición: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request, $id_encriptado)
    {
        try {


            $id = Crypt::decryptString($id_encriptado);
            $validator = Validator::make($request->all(), [
                'conexion' => 'required|exists:conexiones_bds,id',
                'consulta' => 'required|string',
                'nombre_reporte' => 'required|string|max:255|unique:conf_reportes,nombre_reporte,'.$id,
                'renglon' => 'required|integer|min:1|numeric',
                'alcance' => 'required|boolean',
                'parametros_adicionales' => 'required|array',
                'p_usuarios' => 'nullable|array',
                'p_usuarios.*' => 'exists:usuarios,id',
            ], [
                'conexion.required' => 'Debe seleccionar una conexión válida.',
                'consulta.required' => 'La consulta es obligatoria.',
                'nombre_reporte.required' => 'Debe indicar un nombre de reporte.',
                'nombre_reporte.unique' => 'El nombre del reporte ya existe.',
                'renglon.required' => 'Debe indicar el renglón de inicio.',
                'renglon.integer' => 'El renglón debe ser un número entero mayor a 0.',
                'alcance.required' => 'Debe indicar el tipo de alcance.',
                'p_usuarios.*.exists' => 'Uno o más usuarios no existen.',
                'parametros_adicionales.required' => 'Debes agregar al menos un parametro para la generación del reporte.',
                'parametros_adicionales.array' => 'Los parametros adicionales deben ser un arreglo',
            ]);

            if ($validator->fails()) {
                $mensaje = $validator->errors();
                return response()->json(['message' => $mensaje->first()], 422);
            }


            if($request->tipo_conexion == 'mongo'){
                $consulta_clear = $this->confReportesRepo->NOSQLSanitizar($request->consulta);
            }else{
                $consulta_clear = $this->confReportesRepo->SQLSanitizar($request->consulta);
            }

            $reporte = ConfReporte::findOrFail($id);
            $reporte->update([
                'id_conexion' => $request->conexion,
                'consulta_sql' => $consulta_clear,
                'nombre_reporte' => $request->nombre_reporte,
                'renglon_inicio' => $request->renglon,
                'pintar_encabezado' => $request->titulos_columnas ?? false,
            ]);

            // Actualizar usuarios asignados
            DB::table('conf_repo_usuarios')->where('id_reporte', $id)->delete();
            if ($request->alcance == 0) {
                DB::table('conf_repo_usuarios')->insert([
                    'id_reporte' => $id,
                    'alcance' => 0,  // Alcance para todos los usuarios
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            //Usuarios del reporte
            $usuarios_reporte [] = [
                'id_reporte' => $id,
                'id_usuario' =>null,
                'alcance'=>0,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if($request->alcance == 1){
                foreach ($request->p_usuarios as $usuario_id) {
                    $usuarios_reporte [] = [
                        'id_reporte' => $id,
                        'id_usuario' => $usuario_id,
                        'alcance'=>1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            if(sizeof($usuarios_reporte)>0){
                DB::table('conf_repo_usuarios')->where('id_reporte',$id)->delete();
                DB::table('conf_repo_usuarios')->insert($usuarios_reporte);
            }


            DB::table('conf_rep_parametros')->where('id_reporte', $id)->delete();
            if ($request->has('parametros_adicionales')) {
                $parametros_reporte = [];
                foreach ($request->parametros_adicionales as $parametro) {
                    if($request->tipo_conexion == 'mongo'){
                        $consulta_parametro_clear = $this->confReportesRepo->NOSQLSanitizar($parametro['valor'],true);
                    }else{
                        $consulta_parametro_clear = $this->confReportesRepo->SQLSanitizar($parametro['valor'],true);
                    }
                    $parametros_reporte [] =[
                        'id_reporte' => $id,
                        'reporte_parametro_campo' => \Illuminate\Support\Str::upper($parametro['nombre']),
                        'reporte_parametro_orden' => $parametro['orden'],
                        'reporte_parametro_lista_valores' => $parametro['lista'] ?? null,
                        'reporte_parametro_coleccion_valores' => $parametro['lista_coleccion'] ?? null,
                        'reporte_parametro_valor' => $parametro['valor'] ? $consulta_parametro_clear :  null,
                        'reporte_creado_por' => auth()->id() ?? 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    
                }
                DB::table('conf_rep_parametros')->insert($parametros_reporte);
            }
            return response()->json(['message' => 'Reporte actualizado exitosamente!'], 200);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return response()->json(['error' => 'ID inválido o modificado.'], 400);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Ocurrió un error al actualizar el reporte.',
                'exception' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
