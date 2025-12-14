<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Ecoparques\EcoparqueController;
use App\Http\Controllers\Api\V1\EcoparqueUserController;

// CRUD de Ecoparques - apiResource excepto update (requiere multipart/form-data)
Route::apiResource('ecoparques', EcoparqueController::class)->except(['update']);
// POST para update permite envío de archivos (imágenes) via multipart/form-data
Route::post('/ecoparques/{ecoparque}', [EcoparqueController::class,'update']);

//__________________________________________________________________________________

// Rutas adicionales para los selectores
Route::get('users', [EcoparqueUserController::class, 'allUsers']);
Route::get('ecoparques-list', [EcoparqueUserController::class, 'allEcoparques']);


      // Rutas para la gestión de usuarios por ecoparque
        Route::prefix('ecoparques/{ecoparque_id}/users')->group(function () {
            Route::get('/', [EcoparqueUserController::class, 'index']);
            Route::post('/', [EcoparqueUserController::class, 'store']);
            Route::put('/{ecoparqueUser}', [EcoparqueUserController::class, 'update']);
            Route::delete('/{ecoparqueUser}', [EcoparqueUserController::class, 'destroy']);
        });


        Route::get('ecoparque-permissions', [EcoparqueUserController::class, 'allEcoparquePermissions']);

     
//__________________________________________________________________________________

   Route::middleware('auth:sanctum')->group(function () {
        // Ecoparques filtrados por permisos del usuario
        Route::get('ecoparques-horarios', [EcoparqueController::class, 'allEcoparquesHorarios']);   
        Route::get('ecoparques-por-permisos', [EcoparqueController::class, 'ecoparques_por_permisos_metodo']);
        
        // ALIAS DEPRECADO - TODO: Eliminar después de actualizar frontend
        Route::get('ecoparques_por_permisos2', [EcoparqueController::class, 'ecoparques_por_permisos_metodo']);
    });

//__________________________________________________________________________________

