<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Media\MediaController;

Route::post('/media', [MediaController::class,'store']);     // subir archivo
Route::delete('/media/{disk}/{path}', [MediaController::class,'destroy']); // borrar
