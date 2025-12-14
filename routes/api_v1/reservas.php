<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Reservas\ReservaController;
use App\Http\Controllers\Api\V1\Reservas\DisponibilidadController;

// Ruta explícita usada por el frontend (batch confirm):
// POST /api/v1/ecoparques/reservas/confirmar_grupo
Route::post('ecoparques/reservas/confirmar_grupo', [\App\Http\Controllers\Api\V1\Ecoparques\ReservaController::class, 'confirmarGrupo'])
    ->middleware('auth:sanctum');

// Ruta para registrar salida (hora_salida) y actualizar estado a 4
Route::post('ecoparques/reservas/registrar_salida', [\App\Http\Controllers\Api\V1\Ecoparques\ReservaController::class, 'registrarSalidaGrupo'])
    ->middleware('auth:sanctum');

// Todas requieren Sanctum según tu política
Route::middleware(['auth:sanctum'])->prefix('reservas')->group(function () {
    // CRUD de reservas
    Route::get('/',            [ReservaController::class, 'index']);   // ?search=&page=
    Route::post('/',           [ReservaController::class, 'store']);   // crear
    Route::get('{id}',         [ReservaController::class, 'show']);    // ver
    Route::put('{id}',         [ReservaController::class, 'update']);  // actualizar
    Route::delete('{id}',      [ReservaController::class, 'destroy']); // eliminar

    // Acciones de dominio
    Route::post('{id}/cancelar', [ReservaController::class, 'cancelar']);
    Route::post('{id}/confirmar', [ReservaController::class, 'confirmar']);
});

// Endpoints de disponibilidad por ecoparque (servicio de consultas)


Route::prefix('ecoparques/{ecoparque}')->group(function () {
    //Route::get('disponibilidad', [DisponibilidadController::class, 'porFecha'])->middleware('auth:sanctum');       // ?fecha=YYYY-MM-DD
    Route::get('horarios',       [DisponibilidadController::class, 'horarios'])->middleware('auth:sanctum');       // lista horarios activos

});
