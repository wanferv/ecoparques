<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php', 
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
         $middleware->alias([
           // 'soap.audit' => \App\Http\Middleware\SoapAuditMiddleware::class,
             'consume.sso' => \App\Http\Middleware\ConsumeSsoJwt::class,
             'log.federation' => \App\Http\Middleware\LogFederation::class,

        ]);
         // Si quieres que sea global:
         $middleware->append(\App\Http\Middleware\AuditLog::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
