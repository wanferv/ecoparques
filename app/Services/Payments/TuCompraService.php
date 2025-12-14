<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TuCompraService
{
    protected $baseUrl;
    protected $usuario;
    protected $clave;
    protected $terminal;

    public function __construct()
    {
        $this->baseUrl = config('tucompra.base_url', 'https://ws.tucompra.net/tcWSDRest/api');
        $this->usuario = config('tucompra.usuario');
        $this->clave = config('tucompra.clave');
        $this->terminal = config('tucompra.terminal');
    }

    /**
     * Autentica contra TuCompra y retorna el token de seguridad (tokenSeguridad)
     * @param string|null $usuario
     * @param string|null $clave
     * @param string|null $terminal
     * @return array respuesta decodificada
     */
    public function autenticar(?string $usuario = null, ?string $clave = null, ?string $terminal = null): array
    {
        $payload = [
            'usuario' => $usuario ?? $this->usuario,
            'clave' => $clave ?? $this->clave,
            'terminal' => $terminal ?? $this->terminal,
        ];

        try {
            $resp = Http::timeout(10)
                ->post($this->baseUrl . '/autenticarUsuario', $payload);

            $data = $resp->json();
            return $data ?: [];
        } catch (\Exception $e) {
            Log::error('TuCompraService::autenticar error: ' . $e->getMessage());
            return ['codigoRespuesta' => '99', 'mensaje' => 'Error de conexión', 'error' => $e->getMessage()];
        }
    }

    /**
     * Llamada genérica a un endpoint de TuCompra con token opcional
     * @param string $path (sin slash inicial)
     * @param array $payload
     * @param string|null $token
     * @return array
     */
    public function request(string $path, array $payload = [], ?string $token = null): array
    {
        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($path, '/');
        $headers = [];
        if ($token) {
            $headers['Authorization'] = 'Bearer ' . $token;
        }

        try {
            $resp = Http::withHeaders($headers)->timeout(15)->post($url, $payload);
            return $resp->json() ?: [];
        } catch (\Exception $e) {
            Log::error("TuCompraService::request {$path} error: " . $e->getMessage());
            return ['codigoRespuesta' => '99', 'mensaje' => 'Error de conexión', 'error' => $e->getMessage()];
        }
    }
}
