<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\OpenData\OpenDataController;
use App\Http\Controllers\Api\V1\Reservas\DisponibilidadController;

Route::get('/opendata/reservas', [OpenDataController::class,'reservas']); // CSV/JSON

