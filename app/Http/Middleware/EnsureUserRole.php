<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            abort(403, 'No autorizado');
        }

        $user = Auth::user();

        // Convertir los roles del parámetro a enum values
        $allowedRoles = array_map(function ($role) {
            return match ($role) {
                'admin' => UserRole::ADMIN,
                'employee' => UserRole::EMPLOYEE,
                'user' => UserRole::USER,
                default => null,
            };
        }, $roles);

        $allowedRoles = array_filter($allowedRoles);

        if (! in_array($user->role, $allowedRoles)) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        return $next($request);
    }
}
