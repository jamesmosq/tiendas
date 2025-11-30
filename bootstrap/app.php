<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\Access\AuthorizationException;
use MoonShine\Crud\Exceptions\UnauthorizedException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Manejar excepciones de autorización de MoonShine
        $exceptions->render(function (UnauthorizedException $e, Request $request) {
            return redirect()
                ->route('moonshine.page', ['pageUri' => 'error'])
                ->with([
                    'code' => 403,
                    'message' => 'No tienes permisos para acceder a este recurso.'
                ]);
        });

        // También manejar AuthorizationException de Laravel por si acaso
        $exceptions->render(function (AuthorizationException $e, Request $request) {
            // Solo aplicar a rutas de MoonShine
            if ($request->is('admin/*') || $request->is('moonshine/*')) {
                return redirect()
                    ->route('moonshine.page', ['pageUri' => 'error'])
                    ->with([
                        'code' => 403,
                        'message' => 'No tienes permisos para acceder a este recurso.'
                    ]);
            }
        });
    })->create();
