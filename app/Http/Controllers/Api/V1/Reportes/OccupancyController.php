<?php
namespace App\Http\Controllers\Api\V1\Reportes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Ecoparques\ReservaService;

class OccupancyController extends Controller
{
    protected $reservaService;
    public function __construct(ReservaService $reservaService)
    {
        $this->reservaService = $reservaService;
    }

    /**
     * Devuelve el conteo actual de personas dentro de cada ecoparque
     * GET /api/v1/reportes/ocupacion-actual
     */
    public function ocupacionActual(Request $request)
    {
        $data = $this->reservaService->ocupacionActualPorEcoparque();
        return response()->json($data);
    }
}
