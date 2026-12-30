<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Nombres cortos para usar en routes/web.php
        $middleware->alias([
            'acceso' => \App\Http\Middleware\AccesoSistema::class,  // sesión + cuenta activa (o libre si LOGIN_ACTIVO=false)
            'rol'    => \App\Http\Middleware\VerificarRol::class,    // limita una ruta a ciertos roles (aún sin usar)
        ]);

        // Quien no ha iniciado sesión va al login; quien ya inició y abre /login va al inicio.
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Acceso denegado (403): se anota en la bitácora y se manda al inicio con un mensaje (REQ-003).
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, Request $request) {
            if ($e->getStatusCode() !== 403 || $request->expectsJson()) {
                return null;
            }

            \App\Models\Bitacora::registrar(
                accion: 'acceso_denegado',
                entidad: 'ruta',
                resultado: 'denegado',
                detalle: $request->method() . ' /' . $request->path(),
            );

            // Si el 403 ocurrió en el inicio mismo, volver a él sería un ciclo infinito.
            if ($request->routeIs('dashboard')) {
                return null;
            }

            return redirect()->route('dashboard')->with('error', 'No tienes permisos para ver esta sección');
        });

        // Envío más pesado que post_max_size: PHP descarta los datos antes de abrir la sesión,
        // así que el aviso viaja en la URL. Se vuelve al listado del módulo (/bancos, /machotes…).
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, Request $request) {
            return $request->expectsJson() ? null : redirect('/' . $request->segment(1) . '?archivo_grande=1');
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
