<?php

namespace App\Http\Controllers\Api\V1\OpenData;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OpenDataController extends Controller
{
    /**
     * Retorna datos abiertos de ecoparques en formato JSON.
     */
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => [
                ['id' => 1, 'nombre' => 'Cristo Rey', 'slug' => 'cristo-rey', 'activo' => true],
                ['id' => 2, 'nombre' => 'Pance', 'slug' => 'pance', 'activo' => true],
            ]
        ]);
    }

    /**
     * Retorna un ecoparque específico.
     */
    public function show($id)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $id,
                'nombre' => "Ecoparque $id",
                'activo' => true,
            ]
        ]);
    }
}
