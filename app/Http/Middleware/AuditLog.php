<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AuditLog
{
    public function handle(Request $request, Closure $next)
    {
        return $next($request);
    }

    public function terminate($request, $response)
    {
        Log::channel('audit')->info('audit', [
            'ip'    => $request->ip(),
            'userId'=> optional($request->user())->id,
            'method'=> $request->method(),
            'path'  => $request->path(),
            'status'=> $response->getStatusCode(),
        ]);
    }
}
