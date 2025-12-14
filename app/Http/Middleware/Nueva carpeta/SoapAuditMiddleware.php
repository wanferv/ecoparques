<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Bus;

class SoapAuditMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $start = microtime(true);
        $cid = (string) Str::uuid();

        app()->instance('audit.correlation_id', $cid);

        $response = null; $error = null;
        try {
            $response = $next($request);
            return $response;
        } catch (\Throwable $e) {
            $error = $e; throw $e;
        } finally {
            $raw = $request->getContent() ?? '';
            $soapAction = $request->header('SOAPAction') ?? $this->guessOperationFromXml($raw);

            $entry = [
                'id'             => (string) Str::uuid(),
                'correlation_id' => $cid,
                'channel'        => 'soap',
                'service'        => $this->guessServiceFromPath($request->path()),
                'operation'      => $soapAction,
                'action'         => null,
                'route'          => $request->path(),
                'method'         => $request->method(),
                'user_id'        => optional($request->user())->id,
                'username'       => optional($request->user())->email,
                'roles'          => optional($request->user())->getRoleNames()?->implode(','),
                'client_ip'      => $this->clientIp($request),
                'user_agent'     => substr((string)$request->userAgent(), 0, 255),
                'request_headers'=> json_encode($this->headersSafe($request)),
                'request_hash'   => hash('sha256', $raw),
                'request_size'   => strlen($raw),
                'changes'        => null,
                'success'        => $error === null && optional($response)->getStatusCode() < 500,
                'status_code'    => optional($response)->getStatusCode() ?? ($error ? 500 : 200),
                'duration_ms'    => (int)((microtime(true) - $start) * 1000),
                'error'          => $error?->getMessage(),
                'created_at'     => now(),
                'updated_at'     => now(),
            ];

            Bus::dispatch(new \App\Jobs\WriteAuditLog($entry));
        }
    }

    protected function guessOperationFromXml(string $xml): ?string {
        if (!$xml) return null;
        if (preg_match('/<soap:Body[^>]*>\s*<([a-zA-Z0-9_:\-]+)\b/i', $xml, $m)) {
            return $m[1]; // p.ej. ns1:CrearReserva
        }
        return null;
    }

    protected function guessServiceFromPath(string $path): ?string {
        $parts = explode('/', trim($path, '/'));
        return end($parts) ?: 'soap';
    }

    protected function clientIp(Request $r): string {
        $xff = $r->headers->get('X-Forwarded-For');
        return $xff ? explode(',', $xff)[0] : $r->ip();
    }

    protected function headersSafe(Request $r): array {
        $h = $r->headers->all();
        foreach (config('audit.masked_fields') as $key) {
            if (isset($h[$key])) $h[$key] = ['***'];
        }
        return $h;
    }
}
