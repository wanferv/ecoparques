<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogFederation
{
    public function handle(Request $request, Closure $next)
    {
        $corr = $request->header('X-Correlation-Id', Str::uuid()->toString());
        Log::withContext(['corr' => $corr, 'ip' => $request->ip(), 'path' => $request->path()]);
        Log::channel('federation')->info('IN: '.$request->method().' '.$request->fullUrl(), [
            'ua' => $request->userAgent(),
            'has_jwt_token' => $request->has('jwt_token'),
            'query' => $request->query(),
        ]);

        $response = $next($request);

        Log::channel('federation')->info('OUT', [
            'status' => $response->getStatusCode(),
        ]);

        return $response->header('X-Correlation-Id', $corr);
    }
}
