<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ConexionesController;
use App\Http\Controllers\Configuraciones\ConfReportesController;
use App\Http\Controllers\Configuraciones\PlantillasController;
use App\Http\Controllers\ConsultadeReportesController;
use App\Http\Controllers\UsuariosController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::get('/', function () {
    return Inertia::render('auth/Login');
})->name('home');

Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('login', [AuthenticatedSessionController::class, 'store']);
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Todas las rutas protegidas por auth
Route::middleware(['auth','verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('Conexiones/AgregarConexion');
    })->name('dashboard');

    Route::get('conexiones', function () {
        return Inertia::render('Conexiones');
    })->name('conexiones');

    Route::get('/tabla', [ConexionesController::class, 'tabla'])->name('tabla');
    Route::post('conexiones/probar', [ConexionesController::class, 'probar']);
    Route::get('conexiones/agregar', [ConexionesController::class, 'create'])->name('enviar');
    Route::post('conexiones/guardar', [ConexionesController::class, 'store'])->name('guardar');
    Route::get('conexiones/{id_encrypted}/editar', [ConexionesController::class, 'edit'])->name('editar');
    Route::put('conexiones/{id_encrypted}/actualizar', [ConexionesController::class, 'update'])->name('actualizar');
    Route::get('conexiones/usar/{id_encrypted}', [ConexionesController::class, 'usar'])->name('usar');
    Route::post('conexiones/consultar/{id_encrypted}', [ConexionesController::class, 'consultar'])->name('consultar');

    Route::prefix('configuraciones')->group(function () {
        Route::prefix('reportes')->group(function () {
            Route::get('/', [ConfReportesController::class, 'index']);
            Route::get('crear', [ConfReportesController::class, 'create'])->name('configuraciones.reportes.crear');
            Route::post('crear', [ConfReportesController::class, 'store'])->name('configuraciones.reportes.guardar');
            Route::get('{id_encriptado}/editar', [ConfReportesController::class, 'edit'])->name('configuraciones.reportes.editar');
            Route::put('{id_encriptado}/editar', [ConfReportesController::class, 'update'])->name('configuraciones.reportes.actualizar');
        });

        Route::prefix('plantillas-reportes')->group(function () {
            Route::post('nueva', [PlantillasController::class, 'store']);
        });
    });

    Route::prefix('reportes')->group(function () {
        Route::get('internos', [ConsultadeReportesController::class, 'internos']);
        Route::get('parametro/{id}', [ConsultadeReportesController::class, 'parametro']);
    });
    Route::prefix('reportes')->group(function () {
        Route::get('internos', [ConsultadeReportesController::class, 'internos']);
        Route::get('parametro/{id}', [ConsultadeReportesController::class, 'parametro']);
        Route::get('obtener-informacion', [ConsultadeReportesController::class, 'obtenerInformacionDelReporte']);
    });

    Route::prefix('usuarios')->group(function () {
        Route::get('/', [UsuariosController::class, 'index'])->name('usuarios');
        Route::get('crear',[UsuariosController::class, 'create'])->name('usuarios.crear');
        Route::post('guardar',[UsuariosController::class, 'store'])->name('usuarios.guardar');
        Route::get('editar/{id_encriptado}',[UsuariosController::class, 'edit'])->name('usuarios.editar');
        Route::put('actualizar/{id_encriptado}',[UsuariosController::class, 'update'])->name('usuarios.actualizar');
        Route::delete('eliminar/{id_encriptado}',[UsuariosController::class, 'destroy'])->name('usuarios.eliminar');
    });
});

require __DIR__ . '/auth.php';
require __DIR__ . '/api.php';

/*
 * require __DIR__.'/settings.php';
 *
 * require __DIR__.'/auth.php';
 */
