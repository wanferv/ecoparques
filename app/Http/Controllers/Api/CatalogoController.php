<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EcoTipoIdentificacion;
use App\Models\EcoGenero;
use App\Models\EcoPais;
use App\Models\EcoOcupacion;
use App\Models\EcoCiudad;
use App\Models\EcoComuna;
use App\Services\Ecoparques\CatalogoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class CatalogoController extends Controller
{
    protected $catalogoService;
    // Inyección de dependencias del servicio
    public function __construct(CatalogoService $catalogoService)
    {
        $this->catalogoService = $catalogoService;
    }

    /**
     * Devuelve los horarios de un ecoparque por su ID.
     * @param int $ecoparque_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function horariosPorEcoparque($ecoparque_id)
    {
        try {
            $horarios = $this->catalogoService->obtenerHorariosPorEcoparque($ecoparque_id);
            return response()->json(['data' => $horarios]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al obtener los horarios: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Devuelve todos los catálogos principales.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            // Llama al servicio para obtener todos los catálogos de una vez
            $catalogos = $this->catalogoService->obtenerCatalogosPrincipales();

            return response()->json($catalogos);

        } catch (\Exception $e) {
            // Manejo de errores
            return response()->json(['message' => 'Error al cargar los catálogos: ' . $e->getMessage()], 500);
        }
    }


    public function tiposIdentificacion()
    {
        $tipos = EcoTipoIdentificacion::all();
        return response()->json($tipos);
    }

    public function generos()
    {
        $generos = EcoGenero::all();
        return response()->json($generos);
    }

    public function paises()
    {
        $paises = EcoPais::all();
        return response()->json($paises);
    }

    public function ocupaciones()
    {
        $ocupaciones = EcoOcupacion::all();
        return response()->json($ocupaciones);
    }

    public function ciudades(EcoPais $pais)
    {
        $ciudades = $pais->ciudades;

        return response()->json($ciudades);
    }
    

    public function comunas(EcoCiudad $ciudad)
    {
        $comunas = $ciudad->comunas;
        return response()->json($comunas);
    }

    /**
     * Devuelve los estados de reserva.
     * @return \Illuminate\Http\JsonResponse
     */
    public function estadosReserva()
    {
        $estados = \App\Models\EcoEstadoReserva::all();
        return response()->json(['data' => $estados]);
    }
}