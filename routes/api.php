<?php

use Illuminate\Support\Facades\Route;
use App\Http\Repositorios\CatalogosRep;
Route::prefix('api')->group(function () {
    Route::prefix('catalogos')->group(function(){
        Route::get("plantillas",[CatalogosRep::class,'todasPlantillasDisponibles']);
        Route::get("usuarios",[CatalogosRep::class,'todasUsuariosReporteador']);
    });
});