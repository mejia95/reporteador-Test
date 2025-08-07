<?php

namespace App\Http\Controllers;

use App\Models\Conexiones_bds;
use App\Models\Drivers_conexion;
use App\Models\Usuarios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Inertia\Controller;
use Inertia\Inertia;

class ConexionesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function tabla(Request $request)
    {
        $datos_conexion = [];
        $pagina = $request->pagina ?? 1;
        $limite = 10;
        $i = 0;
        $busqueda = $request->busqueda ?? null;
        $tipo_conexion = $request->tipo_conexion ?? null;
        $ordenarPor = $request->ordenarPor ?? 'conexiones_bds.created_at';
        $orden = $request->orden ?? 'desc';
        try {
            $query = Conexiones_bds::join('drivers_conexion', 'conexiones_bds.conexion_tipo', '=', 'drivers_conexion.id')
                ->join('perfiles_usuarios', 'perfiles_usuarios.usuario_id', '=', 'conexiones_bds.conexion_creada_usuario')
                ->join('usuarios', 'usuarios.id', '=', 'conexiones_bds.conexion_creada_usuario')
                ->select(
                    'conexiones_bds.id',
                    'conexiones_bds.conexion_nombre',
                    'conexiones_bds.conexion_usuario',
                    'conexiones_bds.conexion_host',
                    'conexiones_bds.conexion_password',
                    'conexiones_bds.conexion_puerto',
                    'conexiones_bds.conexion_nombre_db',
                    'conexiones_bds.conexion_usuario',
                    'conexiones_bds.conexion_password',
                    'conexiones_bds.created_at',
                    'drivers_conexion.etiqueta as tipo_conexion_nombre',
                    'drivers_conexion.id as tipo_conexion'
                )
                ->selectRaw('UPPER(perfiles_usuarios.perfil_nombre) as perfil_nombre')
                ->selectRaw('UPPER(perfiles_usuarios.perfil_primer_apellido) as perfil_primer_apellido')
                ->selectRaw('UPPER(perfiles_usuarios.perfil_segundo_apellido) as perfil_segundo_apellido');

            if ($busqueda) {
                $query->where(function ($q) use ($busqueda) {
                    $q
                        ->orWhere('conexion_nombre', 'like', '%' . $busqueda . '%')
                        ->orWhere('drivers_conexion.etiqueta', $busqueda)
                        // ->orWhereRaw('CONCAT(COALESCE(conexion_host,""),":",COALESCE(conexion_puerto,"")) LIKE ?', ['%' . $busqueda . '%'])
                        ->orWhere(DB::raw('CONCAT(COALESCE(conexion_host,""),":",COALESCE(conexion_puerto,""))'), 'LIKE', '%' . $busqueda . '%')
                        ->orWhereRaw('CONCAT(COALESCE(perfil_nombre,"")," ",COALESCE(perfil_primer_apellido,"")," ",COALESCE(perfil_segundo_apellido,"")) LIKE ?', ['%' . $busqueda . '%'])
                        ->orWhere('conexion_nombre_db', 'like', '%' . $busqueda . '%');
                });
            }
            if ($tipo_conexion) {
                $query->orWhereIn('drivers_conexion.id', $tipo_conexion);
            }

            $conexiones = $query->orderBy($ordenarPor, $orden)->paginate(10, ['*'], 'page', $request->input('pagina', 1));

            $conexiones->getCollection()->transform(function ($item) {
                $item->fecha_creacion = \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i:s');

                $item->id_encrypted = Crypt::encrypt($item->id);
                return $item;
            });

            foreach ($conexiones as $conexion) {
                $datos_conexion['data'][] = [
                    'index' => $pagina * $limite - $limite + 1 + $i,
                    'conexion_host' => $conexion->conexion_host,
                    'conexion_nombre' => $conexion->conexion_nombre,
                    'conexion_nombre_db' => $conexion->conexion_nombre_db,
                    'conexion_password' => $conexion->conexion_password,
                    'conexion_puerto' => $conexion->conexion_puerto,
                    'conexion_usuario' => $conexion->conexion_usuario,
                    'created_at' => $conexion->created_at,
                    'fecha_creacion' => $conexion->fecha_creacion,
                    'id_encrypted' => Crypt::encrypt($conexion->id),
                    'perfil_nombre' => $conexion->perfil_nombre,
                    'perfil_primer_apellido' => $conexion->perfil_primer_apellido,
                    'perfil_segundo_apellido' => $conexion->perfil_segundo_apellido,
                    'null' => $conexion->null,
                    'tipo_conexion' => $conexion->tipo_conexion,
                    'tipo_conexion_nombre' => $conexion->tipo_conexion_nombre,
                ];
                $i++;
            }
            $datos_conexion['total'] = $conexiones->total();
            $datos_conexion['per_page'] = $conexiones->perPage();
            $datos_conexion['current_page'] = $conexiones->currentPage();
            $datos_conexion['last_page'] = $conexiones->lastPage();
            $datos_conexion['from'] = $conexiones->firstItem();
            $datos_conexion['to'] = $conexiones->lastItem();

            return response()->json([
                'success' => true,
                'conexion' => $datos_conexion,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Hay un error',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $usuarios = Usuarios::all();
        $tipos_conexion = Drivers_conexion::all();
        return Inertia::render('Conexiones/AgregarConexion', [
            'tipos_conexion' => $tipos_conexion,
            $usuarios,
            'usuarios' => $usuarios,
            'usuario' => $request->user(),
        ]);
    }

    private function probarConexion($request)
    {
        // dd($request);
        $driver = Drivers_conexion::find($request->conexion_tipo);
        if (!$driver) {
            return ['success' => false, 'error' => 'Tipo de conexión no encontrado'];
        }
        $etiqueta = strtolower($driver->etiqueta);
        $puerto = $request->conexion_puerto ?: $driver->puerto_default;

        if ($etiqueta === 'mongo' && !empty($request->conexion_uri)) {
            // Validar formato básico de la URI
            if (!preg_match('/^mongodb(\+srv)?:\/\/.*/', $request->conexion_uri)) {
                return ['success' => false, 'error' => 'La URI de MongoDB no es válida'];
            }
            // Validar que la URI tenga host y puerto válidos
            $parsed = parse_url($request->conexion_uri);
            if (empty($parsed['host'])) {
                return ['success' => false, 'error' => 'La URI debe contener un host válido'];
            }
            // Si no es +srv, validar puerto
            if (strpos($request->conexion_uri, 'mongodb+srv://') !== 0) {
                // Extraer el puerto del host si está presente
                $hostPort = explode(':', $parsed['host']);
                if (isset($hostPort[1]) && !is_numeric($hostPort[1])) {
                    return ['success' => false, 'error' => 'El puerto de la URI no es válido'];
                }
            }
            if (empty($request->conexion_nombre_db)) {
                return ['success' => false, 'error' => 'El campo base de datos es obligatorio'];
            }
            try {
                $client = new \MongoDB\Client($request->conexion_uri, [], ['serverSelectionTimeoutMS' => 5000, 'connectTimeoutMS'=>3000]);
                // Esto forzará la conexión real
                $client->selectDatabase($request->conexion_nombre_db)->listCollections();
                return ['success' => true];
            } catch (MongoDB\Driver\Exception\ConnectionTimeoutException $e) {
                return ['success' => false, 'error' => 'No se pudo conectar al servidor MongoDB: ' . $e->getMessage()];
            } catch (MongoDB\Driver\Exception\InvalidArgumentException $e) {
                return ['success' => false, 'error' => 'La URI de MongoDB es inválida: ' . $e->getMessage()];
            } catch (\Exception $e) {
                $msg = $e->getMessage();
                if (str_contains($msg, 'Authentication failed')) {
                    $msg = 'Autenticación fallida: usuario, contraseña o base de datos incorrectos.';
                }
                return ['success' => false, 'error' => $msg];
            }
        }
        $campos = [
            'conexion_tipo' => 'El campo tipo de conexión es obligatorio',
            'conexion_host' => 'El campo Host o URI es obligatorio',
            'conexion_puerto' => 'El campo puerto es obligatorio',
            'conexion_usuario' => 'El campo usuario es obligatorio',
            'conexion_password' => 'El campo contraseña es obligatorio',
            'conexion_nombre_db' => 'El campo base de datos es obligatorio',
        ];

        foreach ($campos as $campo => $mensaje) {
            if (empty($request->$campo)) {
                return ['success' => false, 'error' => $mensaje];
            }
            if ($campo === 'conexion_puerto' && !preg_match('/^\d+$/', $request->$campo)) {
                return ['success' => false, 'error' => 'El puerto solo debe contener números'];
            }
            if ($campo === 'conexion_nombre_db' && !preg_match('/^[a-zA-Z0-9_]+$/', $request->$campo)) {
                return ['success' => false, 'error' => 'El nombre de la base de datos puede contener letras, números y guiones bajos'];
            }
            if ($campo === 'conexion_usuario' && !preg_match('/^[a-zA-Z0-9_]+$/', $request->$campo)) {
                return ['success' => false, 'error' => 'El nombre de usuario puede contener letras, números y guiones bajos'];
            }
            if ($campo === 'conexion_password' && !preg_match('/^[a-zA-Z0-9_!@#$%^&*()]+$/', $request->$campo)) {
                return ['success' => false, 'error' => 'La contraseña puede contener letras, números y algunos caracteres especiales (_!@#$%^&*())'];
            }
            if ($campo === 'conexion_host' && !filter_var($request->$campo, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
                return ['success' => false, 'error' => 'El host debe ser un nombre de dominio válido'];
            }
        }

        try {
            if ($etiqueta === 'mysql') {
                $conexion = @new \mysqli(
                    $request->conexion_host,
                    $request->conexion_usuario,
                    $request->conexion_password,
                    $request->conexion_nombre_db,
                    $puerto
                );
                if ($conexion->connect_errno) {
                    return ['success' => false, 'error' => $conexion->connect_error];
                }
                $conexion->close();
                return ['success' => true];
            } elseif ($etiqueta === 'oracle') {
                $host = $request->conexion_host;
                $nombre_db = $request->conexion_nombre_db;
                $tns = "(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(HOST={$host})(PORT={$puerto}))(CONNECT_DATA=(SERVICE_NAME={$nombre_db})))";
                $conn = @oci_connect(
                    $request->conexion_usuario,
                    $request->conexion_password,
                    $tns
                );
                if (!$conn) {
                    $e = oci_error();
                    return ['success' => false, 'error' => $e['message']];
                }
                oci_close($conn);
                return ['success' => true];
            } else {
                return ['success' => false, 'error' => 'Tipo de conexión no soportado'];
            }
        } catch (\Throwable $th) {
            return ['success' => false, 'error' => 'Error al establecer la conexión: ' . $th->getMessage()];
        }
    }

    public function store(Request $request)
    {
        try {
            $driver = Drivers_conexion::find($request->input('conexion_tipo'));
            $etiqueta = strtolower($driver->etiqueta ?? '');

            // Si es mongo, extrae datos de la URI antes de validar
            if ($etiqueta === 'mongo') {
                $uri = $request->input('conexion_uri');
                if ($uri) {
                    $parsed = parse_url($uri);
                    $usuario = $parsed['user'] ?? '';
                    $password = $parsed['pass'] ?? '';
                    $host = $parsed['host'] ?? '';
                    $puerto = $parsed['port'] ?? null;
                    if (strpos($uri, 'mongo+srv://') === 0) {
                        $puerto = null;
                    }
                    $request->merge([
                        'conexion_host' => $uri,  // Guardar la URI completa como host
                        'conexion_puerto' => $puerto ?: 27017,
                        'conexion_usuario' => $usuario,
                        'conexion_password' => $password,
                    ]);
                }
            }

            // Reglas de validación condicionales
            $rules = [
                'conexion_tipo' => 'required',
                'conexion_nombre' => 'required|string|max:255|unique:conexiones_bds,conexion_nombre|regex:/^[a-zA-Z0-9_\-\s]+$/',
                'conexion_nombre_db' => ['required', 'string', 'max:255', 'regex:/^[a-z][a-z0-9_]*$/i'],
            ];

            if ($etiqueta === 'mongo') {
                $rules['conexion_uri'] = ['required', 'string', function ($attribute, $value, $fail) {
                    if (!preg_match('/^mongodb(\+srv)?:\/\/(?:[^:@]+:[^@]+@)?[^\/?]+(\/[^?]*)?(\?.+)?$/', $value)) {
                        $fail('La URI de MongoDB no es válida.');
                    }
                }];
                $rules['conexion_host'] = ['required', 'string', 'max:255'];
                $rules['conexion_usuario'] = ['nullable', 'string', 'max:255'];
                $rules['conexion_password'] = ['nullable', 'string', 'max:255'];
                $rules['conexion_puerto'] = ['nullable', 'integer', 'min:1', 'max:65535'];
            } else {
                $rules['conexion_host'] = ['required', 'string', 'max:255', 'regex:/^[a-z0-9.-]+$/i'];
                $rules['conexion_puerto'] = ['required', 'regex:/^\d+$/', 'min:1', 'max:65535'];
                $rules['conexion_usuario'] = ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9_]+$/'];
                $rules['conexion_password'] = ['required', 'regex:/^[a-zA-Z0-9_!@#$%^&*()]+$/'];
            }

            $validator = Validator::make($request->all(), $rules, [
                'conexion_uri.required' => 'La URI de MongoDB es obligatoria',
                'conexion_uri.regex' => 'La URI de MongoDB no es válida',
                'conexion_host.regex' => 'El host solo puede contener letras, números, puntos, guiones y guiones bajos',
                'conexion_puerto.regex' => 'El puerto solo debe contener números',
                'conexion_usuario.regex' => 'El usuario solo puede contener letras, números y guiones bajos',
                'conexion_password.regex' => 'La contraseña solo puede contener letras, números y algunos caracteres especiales (_!@#$%^&*())',
                'conexion_nombre_db.regex' => 'El nombre de la base de datos solo puede contener letras, números y guiones bajos',
                'conexion_tipo.required' => 'El campo tipo de conexión es obligatorio',
                'conexion_nombre.required' => 'El campo nombre de conexión es obligatorio',
                'conexion_nombre.string' => 'El nombre de conexión debe ser texto',
                'conexion_nombre.max' => 'El nombre de conexión no debe exceder los 255 caracteres',
                'conexion_nombre.unique' => 'Ya existe una conexión con este nombre',
                'conexion_host.required' => 'El campo host es obligatorio',
                'conexion_host.string' => 'El host debe ser texto',
                'conexion_host.max' => 'El host no debe exceder los 255 caracteres',
                'conexion_usuario.required' => 'El campo usuario es obligatorio',
                'conexion_usuario.string' => 'El usuario debe ser texto',
                'conexion_usuario.max' => 'El usuario no debe exceder los 255 caracteres',
                'conexion_password.required' => 'El campo contraseña es obligatorio',
                'conexion_nombre_db.required' => 'El campo base de datos es obligatorio',
                'conexion_nombre_db.string' => 'El nombre de la base de datos debe ser texto',
                'conexion_nombre_db.max' => 'El nombre de la base de datos no debe exceder los 255 caracteres'
            ]);

            if ($validator->fails()) {
                $error = $validator->errors();
                $error_mensaje = $error->first();
                return response()->json(['error' => $error_mensaje], 500);
            }
            $host = Str::of($request->input('conexion_host'))->trim()->limit(255);
            $usuario = Str::of($request->input('conexion_usuario'))->trim()->limit(32);
            $nombreDb = Str::of($request->input('conexion_nombre_db'))->trim()->limit(64);
            $nombreConexion = Str::of($request->input('conexion_nombre'))->trim()->limit(255);

            $request->merge([
                'conexion_host' => $host,
                'conexion_usuario' => $usuario,
                'conexion_nombre_db' => $nombreDb,
                'conexion_nombre' => $nombreConexion
            ]);

            $resultado = $this->probarConexion($request);
            if (!$resultado['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se pudo establecer la conexión.',
                    'error' => $resultado['error']
                ], 500);
            }

            $puerto = $request->input('conexion_puerto');
            if (empty($puerto)) {
                $puerto = $driver ? $driver->puerto_default : null;
            }

            // Guardar la URI en el campo host si es mongo, si no el host normal
            $host = $etiqueta === 'mongo'
                ? $request->input('conexion_uri')
                : $request->input('conexion_host');

            $nuevaConexion = Conexiones_bds::create([
                'conexion_tipo' => $request->input('conexion_tipo'),
                'conexion_creada_usuario' => auth()->id() ?? 1,
                'conexion_nombre' => strtoupper($request->input('conexion_nombre')),
                'conexion_host' => $host,
                'conexion_puerto' => $puerto,
                'conexion_usuario' => $request->input('conexion_usuario'),
                'conexion_password' => Crypt::encryptString($request->input('conexion_password')),
                'conexion_nombre_db' => $request->input('conexion_nombre_db'),
            ]);

            $id_encrypted = Crypt::encrypt($nuevaConexion->id);

            return response()->json([
                'success' => true,
                'message' => 'Conexión creada correctamente.',
                'id_encrypted' => $id_encrypted
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error en el controlador',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function probar(Request $request)
    {
        Log::info('Datos recibidos en probar:', [
            'tipo' => $request->conexion_tipo,
            'host' => $request->conexion_host,
            'puerto' => $request->conexion_puerto,
            'usuario' => $request->conexion_usuario,
            'nombre_db' => $request->conexion_nombre_db,
        ]);

        $resultado = $this->probarConexion($request);
        if ($resultado['success']) {
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false, 'error' => $resultado['error']], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id_encrypted)
    {
        $id = Crypt::decrypt($id_encrypted);
        $conexion = Conexiones_bds::findOrFail($id);
        $tipos_conexion = Drivers_conexion::all();

        // Desencriptar la contraseña
        try {
            $conexion->conexion_password = Crypt::decryptString($conexion->conexion_password);
        } catch (\Exception $e) {
            $conexion->conexion_password = '';
        }
        $conexion->id_encrypted = Crypt::encrypt($conexion->id);

        // Si es mongo, agrega el campo UriConexion
        $driver = $tipos_conexion->firstWhere('id', $conexion->conexion_tipo);
        if ($driver && strtolower($driver->etiqueta) === 'mongo') {
            $conexion->UriConexion = $conexion->conexion_host;
        }

        // return \Inertia\Inertia::render('Conexiones/Modificar', [
        //     'tipos_conexion' => $tipos_conexion,
        //     'conexion' => $conexion,
        // ]);
        return Inertia::render('Conexiones/Modificar', [
            'tipos_conexion' => $tipos_conexion,
            'conexion' => $conexion->escapeWhenCastingToString(),
        ]);
    }

    public function update(Request $request, string $id_encrypted)
    {
        try {
            $id = Crypt::decrypt($id_encrypted);
            $driver = Drivers_conexion::find($request->input('conexion_tipo'));
            $etiqueta = strtolower($driver->etiqueta ?? '');

            // Si es mongo, extrae datos de la URI antes de validar
            if ($etiqueta === 'mongo') {
                $uri = $request->input('conexion_uri');
                if ($uri) {
                    $parsed = parse_url($uri);
                    $usuario = $parsed['user'] ?? '';
                    $password = $parsed['pass'] ?? '';
                    $puerto = $parsed['port'] ?? null;
                    if (strpos($uri, 'mongo+srv://') === 0) {
                        $puerto = null;
                    }
                    $request->merge([
                        'conexion_host' => $uri,
                        'conexion_puerto' => $puerto ?: 27017,
                        'conexion_usuario' => $usuario,
                        'conexion_password' => $password,
                    ]);
                }
            }

            // Reglas de validación
            $rules = [
                'conexion_tipo' => 'required',
                'conexion_nombre' => 'required|string|max:255|unique:conexiones_bds,conexion_nombre,' . $id,
                'conexion_nombre_db' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9_]+$/'],
            ];

            if ($etiqueta === 'mongo') {
                $rules['conexion_uri'] = ['required', 'string', 'regex:/^mongodb(\+srv)?:\/\/.*/'];
                $rules['conexion_usuario'] = ['nullable', 'string', 'max:255'];
                $rules['conexion_password'] = ['nullable', 'string', 'max:255'];
                $rules['conexion_puerto'] = ['nullable'];
            } else {
                $rules['conexion_host'] = ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\.\-_]+$/'];
                $rules['conexion_puerto'] = ['required', 'regex:/^\d+$/'];
                $rules['conexion_usuario'] = ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9_]+$/'];
                $rules['conexion_password'] = ['required', 'regex:/^[a-zA-Z0-9_!@#$%^&*()]+$/'];
            }

            $validator = Validator::make($request->all(), $rules, [
                'conexion_uri.required' => 'La URI de MongoDB es obligatoria',
                'conexion_uri.regex' => 'La URI de MongoDB no es válida',
                'conexion_host.regex' => 'El host solo puede contener letras, números, puntos, guiones y guiones bajos',
                'conexion_puerto.regex' => 'El puerto solo debe contener números',
                'conexion_usuario.regex' => 'El usuario solo puede contener letras, números y guiones bajos',
                'conexion_password.regex' => 'La contraseña solo puede contener letras, números y algunos caracteres especiales (_!@#$%^&*())',
                'conexion_nombre_db.regex' => 'El nombre de la base de datos solo puede contener letras, números y guiones bajos',
                'conexion_tipo.required' => 'El campo tipo de conexión es obligatorio',
                'conexion_nombre.required' => 'El campo nombre de conexión es obligatorio',
                'conexion_nombre.string' => 'El nombre de conexión debe ser texto',
                'conexion_nombre.max' => 'El nombre de conexión no debe exceder los 255 caracteres',
                'conexion_nombre.unique' => 'Ya existe una conexión con este nombre',
                'conexion_host.required' => 'El campo host es obligatorio',
                'conexion_host.string' => 'El host debe ser texto',
                'conexion_host.max' => 'El host no debe exceder los 255 caracteres',
                'conexion_usuario.required' => 'El campo usuario es obligatorio',
                'conexion_usuario.string' => 'El usuario debe ser texto',
                'conexion_usuario.max' => 'El usuario no debe exceder los 255 caracteres',
                'conexion_password.required' => 'El campo contraseña es obligatorio',
                'conexion_nombre_db.required' => 'El campo base de datos es obligatorio',
                'conexion_nombre_db.string' => 'El nombre de la base de datos debe ser texto',
                'conexion_nombre_db.max' => 'El nombre de la base de datos no debe exceder los 255 caracteres'
            ]);

            if ($validator->fails()) {
                $error = $validator->errors();
                $error_mensaje = $error->first();
                return response()->json(['error' => $error_mensaje], 500);
            }

            $host = Str::of($request->input('conexion_host'))->trim()->limit(255);
            $usuario = Str::of($request->input('conexion_usuario'))->trim()->limit(32);
            $nombreDb = Str::of($request->input('conexion_nombre_db'))->trim()->limit(64);
            $nombreConexion = Str::of($request->input('conexion_nombre'))->trim()->limit(255);

            $request->merge([
                'conexion_host' => $host,
                'conexion_usuario' => $usuario,
                'conexion_nombre_db' => $nombreDb,
                'conexion_nombre' => $nombreConexion
            ]);

            $resultado = $this->probarConexion($request);
            if (!$resultado['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se pudo establecer la conexión.',
                    'error' => $resultado['error']
                ], 500);
            }

            $conexion = Conexiones_bds::findOrFail($id);
            $puerto = $request->input('conexion_puerto');
            if (empty($puerto)) {
                $puerto = $driver ? $driver->puerto_default : null;
            }

            $host = $etiqueta === 'mongo'
                ? $request->input('conexion_uri')
                : $request->input('conexion_host');

            $conexion->update([
                'conexion_tipo' => $request->input('conexion_tipo'),
                'conexion_creada_usuario' => auth()->id() ?? 1,
                'conexion_nombre' => strtoupper($request->input('conexion_nombre')),
                'conexion_host' => $host,
                'conexion_puerto' => $puerto,
                'conexion_usuario' => $request->input('conexion_usuario'),
                'conexion_password' => Crypt::encryptString($request->input('conexion_password')),
                'conexion_nombre_db' => $request->input('conexion_nombre_db'),
                'conexion_estado' => $request->input('conexion_estado'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Conexión actualizada correctamente.'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error en el controlador',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /*     // public function usar($id_encrypted)
        // {
        //     try {
        //         $id = Crypt::decrypt($id_encrypted);
        //         $conexion = Conexiones_bds::findOrFail($id);

        //         $password = Crypt::decryptString($conexion->conexion_password);
        //         $tipo = strtolower($conexion->tipo_conexion_nombre ?? $conexion->driver->etiqueta ?? '');  // Ajusta según tu modelo
        //         $host = $conexion->conexion_host;
        //         $puerto = $conexion->conexion_puerto;
        //         $usuario = $conexion->conexion_usuario;
        //         $nombre_db = $conexion->conexion_nombre_db;
        //         $uri = $conexion->conexion_uri ?? null;

        //         $tablas = [];
        //         $error = null;

        //         if ($tipo === 'mysql') {
        //             $conn = new \mysqli($host, $usuario, $password, $nombre_db, $puerto);
        //             if ($conn->connect_errno) {
        //                 $error = $conn->connect_error;
        //             } else {
        //                 $result = $conn->query('SHOW TABLES');
        //                 while ($row = $result->fetch_array()) {
        //                     $tablas[] = $row[0];
        //                 }
        //                 $conn->close();
        //             }
        //         } elseif ($tipo === 'oracle') {
        //             $tns = "(DESCRIPTION=(ADDRESS=(PROTOCOL=TCP)(HOST={$host})(PORT={$puerto}))(CONNECT_DATA=(SERVICE_NAME={$nombre_db})))";
        //             $conn = oci_connect($usuario, $password, $tns);
        //             if (!$conn) {
        //                 $e = oci_error();
        //                 $error = $e['message'];
        //             } else {
        //                 $stid = oci_parse($conn, 'SELECT table_name FROM user_tables');
        //                 oci_execute($stid);
        //                 while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS)) {
        //                     $tablas[] = $row['TABLE_NAME'];
        //                 }
        //                 oci_free_statement($stid);
        //                 oci_close($conn);
        //             }
        //         } elseif ($tipo === 'mongo') {
        //             try {
        //                 $uri = $conexion->conexion_host;  // Asumiendo que la URI completa está aquí

        //                 // Asegurarnos de que la URI tenga los parámetros mínimos necesarios
        //                 if (strpos($uri, 'mongodb://') === false && strpos($uri, 'mongodb+srv://') === false) {
        //                     $uri = 'mongodb://' . $uri;
        //                 }

        //                 // Opciones de conexión
        //                 $options = [
        //                     'serverSelectionTimeoutMS' => 3000,
        //                     'authSource' => $nombre_db  // Asumiendo que el usuario está en la misma BD
        //                 ];

        //                 // Si tenemos usuario y contraseña separados, los añadimos a la URI
        //                 if ($usuario && $password && !str_contains($uri, '@')) {
        //                     $userPass = urlencode($usuario) . ':' . urlencode($password);
        //                     $uri = str_replace('://', '://' . $userPass . '@', $uri);
        //                 }

        //                 $client = new \MongoDB\Client($uri, [], $options);

        //                 // Verificar conexión
        //                 $client->listDatabases();

        //                 // Obtener colecciones
        //                 $collections = $client->selectDatabase($nombre_db)->listCollections();
        //                 foreach ($collections as $collection) {
        //                     $tablas[] = $collection->getName();
        //                 }
        //             } catch (MongoDB\Driver\Exception\AuthenticationException $e) {
        //                 $error = 'Error de autenticación: Verifica usuario/contraseña';
        //             } catch (MongoDB\Driver\Exception\ConnectionTimeoutException $e) {
        //                 $error = 'No se pudo conectar al servidor MongoDB';
        //             } catch (\Exception $e) {
        //                 $error = 'Error de MongoDB: ' . $e->getMessage();
        //             }
        //         } else {
        //             $error = 'Tipo de conexión no soportado';
        //         }
        //         if ($conexion) {
        //             $conexion->id_encrypted = Crypt::encrypt($conexion->id);
        //         }
        //         return Inertia::render('Conexiones/Agregar', [
        //             'conexion' => $conexion,
        //             'tablas' => $tablas,
        //             'error' => $error,
        //         ]);
        //     } catch (\Throwable $th) {
        //         return Inertia::render('Conexiones/Agregar', [
        //             'conexion' => null,
        //             'tablas' => [],
        //             'error' => $th->getMessage(),
        //         ]);
        //     }
        // } */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
