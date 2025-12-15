<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\VerificarCorteAbierto;
use Illuminate\Auth\Access\AuthorizationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'corte.abierto' => VerificarCorteAbierto::class,
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {

        // ✅ 1) Cuando falla Gate/Policy (can:)
        $exceptions->render(function (AuthorizationException $e, $request) {
            return redirect()->route('admin.index')
                ->with('mensaje', 'No tienes permiso para entrar a esa página.')
                ->with('icono', 'warning');
        });

        // ✅ 2) Cuando termina como error HTTP 403
        $exceptions->render(function (HttpExceptionInterface $e, $request) {
            if ($e->getStatusCode() === 403) {
                return redirect()->route('admin.index')
                    ->with('mensaje', 'No tienes permiso para entrar a esa página.')
                    ->with('icono', 'warning');
            }

            return null; // deja que Laravel maneje otros errores
        });
    })
->create();
