<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Perfiles_usuarios;
use App\Models\RolesUsuario;
use App\Models\Usuarios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class UsuariosController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    //     $this->middleware('can:manage-users')->except(['index']);
    // }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $usuarios = Usuarios::join('perfiles_usuarios', 'usuarios.id', '=', 'perfiles_usuarios.usuario_id')
                ->select(
                    'usuarios.id',
                    'usuarios.usuario',
                    'usuarios.usuario_correo',
                    'usuarios.estado',
                    'perfiles_usuarios.perfil_nombre',
                    'perfiles_usuarios.perfil_primer_apellido',
                    'perfiles_usuarios.perfil_segundo_apellido',
                    DB::raw("DATE_FORMAT(usuarios.created_at, '%d/%m/%Y %H:%i:%s') as fecha_creacion")
                )
                ->where('usuarios.estado', '1')
                ->orderBy('usuarios.created_at', 'desc')
                ->paginate(2);

            return Inertia::render('Usuarios/UsuariosLista', [
                'usuarios' => $usuarios->through(fn($usuario) => [
                    // 'id' => $usuario->id,
                    'id' => Crypt::encryptString($usuario->id),
                    'usuario' => e($usuario->usuario),
                    'usuario_correo' => e($usuario->usuario_correo),
                    'estado' => $usuario->estado,
                    'perfil_nombre' => e($usuario->perfil_nombre),
                    'perfil_primer_apellido' => e($usuario->perfil_primer_apellido),
                    'perfil_segundo_apellido' => e($usuario->perfil_segundo_apellido),
                    'fecha_creacion' => e($usuario->fecha_creacion),
                ])
            ]);
        } catch (\Exception $e) {
            Log::error('Error al listar usuarios: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al cargar la lista de usuarios');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $roles = RolesUsuario::all();
            return Inertia::render('Usuarios/CrearUsuarios', [
                'roles' => $roles->map(fn($role) => [
                    'id' => $role->id,
                    'etiqueta' => e($role->etiqueta)
                ])
            ]);
        } catch (\Exception $e) {
            Log::error('Error al cargar formulario de creación: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al cargar el formulario de creación');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validaciones = [
            'usuario_correo' => [
                'required',
                'max:255',
                'email',
                'regex:/^[a-zA-Z0-9._%+-]+@uaemex\.mx$/i',
                'unique:usuarios,usuario_correo'
            ],
            'rol_id' => 'required|exists:roles_usuario,id',
            'perfil_nombre' => 'required|string|max:255|min:1|regex:/^[a-zA-ZÀ-ÿ\s]+$/u',
            'perfil_primer_apellido' => 'required|string|max:255|min:1|regex:/^[a-zA-ZÀ-ÿ\s]+$/u',
            'perfil_segundo_apellido' => 'nullable|string|max:255|regex:/^[a-zA-ZÀ-ÿ\s\-\.\'\_]+$/u',
        ];

        $mensajes = [
            'usuario_correo.required' => 'El correo electrónico es requerido',
            'usuario_correo.email' => 'Debe ser un correo electrónico válido',
            'usuario_correo.regex' => 'Solo se permiten correos institucionales (@uaemex.mx)',
            'usuario_correo.unique' => 'Este correo ya está registrado',
            'rol_id.required' => 'El rol del usuario es requerido',
            'rol_id.exists' => 'El rol seleccionado no es válido',
            'perfil_nombre.required' => 'El nombre es requerido',
            'perfil_nombre.regex' => 'El nombre solo puede contener letras y espacios',
            'perfil_primer_apellido.required' => 'El primer apellido es requerido',
            'perfil_primer_apellido.regex' => 'El apellido solo puede contener letras y espacios',
            'perfil_segundo_apellido.regex' => 'El segundo apellido solo puede contener letras, espacios, guiones, puntos o apóstrofes',
        ];

        $validator = Validator::make($request->all(), $validaciones, $mensajes);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'message' => 'Error en la validación de datos'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $email = $request->input('usuario_correo');
            $username = strstr($email, '@', true);
            $password = Str::random(12);  // Generar contraseña segura

            $usuario = Usuarios::create([
                'usuario' => $username,
                'usuario_correo' => $email,
                'password' => bcrypt($password),
                'estado' => 1,
                'created_at' => now()
            ]);

            Perfiles_usuarios::create([
                'usuario_id' => $usuario->id,
                'perfil_nombre' => $request->input('perfil_nombre'),
                'rol_id' => $request->input('rol_id'),
                'perfil_primer_apellido' => $request->input('perfil_primer_apellido'),
                'perfil_segundo_apellido' => $request->input('perfil_segundo_apellido'),
                'created_at' => now(),
            ]);

            DB::commit();

            // Aquí deberías enviar el correo con la contraseña al usuario
            // Mail::to($email)->send(new NuevoUsuarioMail($username, $password));

            return response()->json([
                'success' => 'Usuario registrado correctamente',
                // 'password' => $password // Solo para desarrollo, eliminar en producción
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al registrar el usuario'
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $id_desencriptado = Crypt::decryptString($id);
            $usuario = Usuarios::with('perfil')->findOrFail($id_desencriptado);
            $roles = RolesUsuario::all();

            return Inertia::render('Usuarios/Update', [
                'usuario' => [
                    'id' => Crypt::encryptString($usuario->id),
                    'usuario' => e($usuario->usuario),
                    'usuario_correo' => e($usuario->usuario_correo),
                    'estado' => $usuario->estado
                ],
                'perfil' => $usuario->perfil ? [
                    'perfil_nombre' => e($usuario->perfil->perfil_nombre),
                    'perfil_primer_apellido' => e($usuario->perfil->perfil_primer_apellido),
                    'perfil_segundo_apellido' => e($usuario->perfil->perfil_segundo_apellido),
                    'rol_id' => $usuario->perfil->rol_id
                ] : null,
                'roles' => $roles->map(fn($role) => [
                    'id' => $role->id,
                    'etiqueta' => e($role->etiqueta)
                ])
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar el formulario de edición');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $id_encriptado = Crypt::decryptString($id);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Este ID no es valido');
        }
        $usuario = Usuarios::findOrFail($id_encriptado);
        $perfil = Perfiles_usuarios::where('usuario_id', $usuario->id)->firstOrFail();

        $validaciones = [
            'usuario_correo' => [
                'required',
                'max:255',
                'email',
                'regex:/^[a-zA-Z0-9._%+-]+@uaemex\.mx$/i',
                Rule::unique('usuarios', 'usuario_correo')->ignore($usuario->id)
            ],
            'estado' => 'required|boolean',
            'password' => 'nullable|min:8|confirmed',
            'rol_id' => 'required|exists:roles_usuario,id',
            'perfil_nombre' => 'required|string|max:255|min:1|regex:/^[a-zA-ZÀ-ÿ\s]+$/u',
            'perfil_primer_apellido' => 'required|string|max:255|min:1|regex:/^[a-zA-ZÀ-ÿ\s]+$/u',
            'perfil_segundo_apellido' => 'nullable|string|max:255|regex:/^[a-zA-ZÀ-ÿ\s\-\.\'\_]+$/u',
        ];

        $mensajes = [
            'usuario_correo.required' => 'El correo electrónico es requerido',
            'usuario_correo.email' => 'Debe ser un correo electrónico válido',
            'usuario_correo.regex' => 'Solo se permiten correos institucionales (@uaemex.mx)',
            'usuario_correo.unique' => 'Este correo ya está registrado',
            'estado.required' => 'El estado es requerido',
            'estado.boolean' => 'El estado debe ser activo o inactivo',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres',
            'password.confirmed' => 'Las contraseñas no coinciden',
            'rol_id.required' => 'El rol del usuario es requerido',
            'rol_id.exists' => 'El rol seleccionado no es válido',
            'perfil_nombre.required' => 'El nombre es requerido',
            'perfil_nombre.regex' => 'El nombre solo puede contener letras y espacios',
            'perfil_primer_apellido.required' => 'El primer apellido es requerido',
            'perfil_primer_apellido.regex' => 'El apellido solo puede contener letras y espacios',
            'perfil_segundo_apellido.regex' => 'El segundo apellido solo puede contener letras, espacios, guiones, puntos o apóstrofes',
        ];

        $validator = Validator::make($request->all(), $validaciones, $mensajes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $updateData = [
                'usuario_correo' => $request->usuario_correo,
                'estado' => $request->estado,
            ];

            if ($request->password) {
                $updateData['password'] = bcrypt($request->password);
            }

            $usuario->update($updateData);

            $perfil->update([
                'rol_id' => $request->rol_id,
                'perfil_nombre' => $request->perfil_nombre,
                'perfil_primer_apellido' => $request->perfil_primer_apellido,
                'perfil_segundo_apellido' => $request->perfil_segundo_apellido,
            ]);

            DB::commit();

            return redirect()->route('usuarios')->with('success', 'Usuario actualizado correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al actualizar usuario: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al actualizar el usuario');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $usuario = Usuarios::findOrFail($id);

            // Eliminación lógica
            $usuario->update(['estado' => 0]);

            return response()->json([
                'success' => 'Usuario desactivado correctamente'
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error al desactivar usuario: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error al desactivar el usuario'
            ], 500);
        }
    }
}
