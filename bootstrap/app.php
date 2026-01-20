<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureUserRole::class,
            'active' => \App\Http\Middleware\EnsureUserIsActive::class,
        ]);

        // Aplicar el middleware de status activo a todas las rutas autenticadas
        $middleware->append(\App\Http\Middleware\EnsureUserIsActive::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Manejar error 419 (Token CSRF expirado)
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Tu sesión ha expirado. Por favor, recarga la página e intenta nuevamente.'], 419);
            }

            // Regenerar la sesión y el token antes de redirigir
            $request->session()->regenerate();
            $request->session()->regenerateToken();

            // Si es una petición POST a login o register, redirigir a la página correspondiente
            if ($request->is('login') || $request->routeIs('login.store')) {
                return redirect()->route('login')
                    ->withInput($request->except('password', '_token'))
                    ->with('error', 'Tu sesión ha expirado. Por favor, intenta nuevamente.');
            }

            if ($request->is('register') || $request->routeIs('register.store')) {
                return redirect()->route('register')
                    ->withInput($request->except('password', '_token', 'password_confirmation'))
                    ->with('error', 'Tu sesión ha expirado. Por favor, intenta nuevamente.');
            }

            return redirect()->back()
                ->withInput($request->except('password', '_token'))
                ->with('error', 'Tu sesión ha expirado. Por favor, intenta nuevamente.');
        });
    })->create();
