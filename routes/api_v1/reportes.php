<?php

use App\Http\Controllers\Api\VisitasPorPaisController;

// Rutas protegidas que requieren autenticación
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('visitas-por-pais', [VisitasPorPaisController::class, 'index']);
});