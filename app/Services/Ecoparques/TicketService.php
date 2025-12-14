<?php

namespace App\Services\Ecoparques;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

use App\Models\EcoReserva;

class TicketService
{
    /**
     * Genera un PDF que contiene un solo ticket de entrada.
     * @param EcoReserva $reserva Objeto de reserva.
     * @return \Illuminate\Http\Response
     */
    public function generarPdf(EcoReserva $reserva)
    {
        // 1. Generar el código QR
        $qrCode = base64_encode(QrCode::format('svg')->size(100)->generate($reserva->codigo_unico_reserva));

        // 2. Cargar la vista del ticket con los datos
        //    Asegúrate de que la vista exista en 'resources/views/tickets/entrada_unica.blade.php'
        $pdf = Pdf::loadView('tickets.entrada_unica', [
            'reserva' => $reserva,
            'qrCode'  => $qrCode
        ]);

    // 3. Devolver el PDF para descarga. Si existe codigo_grupo_reserva, incluirlo en el nombre del archivo.
    $groupSuffix = !empty($reserva->codigo_grupo_reserva) ? ('-group-' . $reserva->codigo_grupo_reserva) : '';
    return $pdf->download('ticket-' . $reserva->codigo_unico_reserva . $groupSuffix . '.pdf');
    }
}