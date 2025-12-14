<?php

namespace App\Http\Controllers\Api\V1\Ecoparques;


use App\Http\Controllers\Controller;
use App\Services\Ecoparques\TicketService;
use Illuminate\Http\Request;
use App\Models\EcoReserva;
use Illuminate\Support\Facades\Log;

class TicketController extends Controller
{
    protected $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    public function generarPdf(string $codigo_unico_reserva)
    {
        // 1. Buscar la reserva por el código único y cargar sus relaciones
        $reserva = EcoReserva::where('codigo_unico_reserva', $codigo_unico_reserva)
                                ->with(['ecoparque', 'horario', 'persona'])
                                ->first();

        // 2. Si la reserva no existe, devolver un error
        if (!$reserva) {
            return response()->json(['message' => 'Reserva no encontrada.'], 404);
        }

        // 3. Llamar al servicio para generar el PDF para la reserva encontrada
        try {
            return $this->ticketService->generarPdf($reserva);
        } catch (\Exception $e) {
            Log::error('Error al generar PDF para el ticket: ' . $e->getMessage());
            return response()->json(['message' => 'Ocurrió un error al generar el ticket.'], 500);
        }
    }
}