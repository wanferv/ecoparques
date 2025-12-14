<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Payments\TuCompraService;
use App\Models\Payment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class PaymentsController extends Controller
{
    protected $tuCompra;

    public function __construct(TuCompraService $tuCompra)
    {
        $this->tuCompra = $tuCompra;
    }

    // POST /api/payments/auth
    public function autenticar(Request $request)
    {
        $resp = $this->tuCompra->autenticar();
        return response()->json($resp);
    }

    // POST /api/payments/init
    public function iniciarPago(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'nullable|string',
            'descripcion' => 'nullable|string',
        ]);

        $reference = Str::uuid()->toString();

        $payment = Payment::create([
            'reference' => $reference,
            'amount' => $request->amount,
            'currency' => $request->currency ?? 'COP',
            'status' => 'created',
            'user_id' => optional($request->user())->id,
            'meta' => ['descripcion' => $request->descripcion ?? null]
        ]);

        // Aquí podríamos llamar a TuCompra para iniciar la transacción si el flujo lo requiere
        return response()->json(['message' => 'Pago creado', 'payment' => $payment], 201);
    }

    // POST /api/payments/confirm
    public function confirmarPago(Request $request)
    {
        $request->validate([
            'reference' => 'required|string|exists:payments,reference',
            'tx_id' => 'nullable|string'
        ]);

        $payment = Payment::where('reference', $request->reference)->firstOrFail();

        // Llamada a TuCompra para confirmar, según su API
        $resp = $this->tuCompra->request('confirmarTransaccion', [
            'reference' => $payment->reference,
            'tx_id' => $request->tx_id
        ]);

        $payment->status = $resp['codigoRespuesta'] === '0' ? 'paid' : 'failed';
        $payment->tx_id = $request->tx_id ?? $payment->tx_id;
        $payment->response_raw = json_encode($resp);
        $payment->save();

        return response()->json(['message' => 'Confirmación procesada', 'resp' => $resp]);
    }

    // GET /api/payments/{reference}
    public function estadoPago($reference)
    {
        $payment = Payment::where('reference', $reference)->firstOrFail();
        return response()->json($payment);
    }
}
