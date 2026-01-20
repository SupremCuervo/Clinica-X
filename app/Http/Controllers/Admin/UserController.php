<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChangeUserRoleRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a listing of users by role.
     */
    public function index(Request $request): View|JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        $role = $request->get('role', 'all');
        $search = $request->get('search', '');

        $query = User::query();

        // Filtrar por rol si se especifica
        if ($role !== 'all') {
            $roleEnum = match ($role) {
                'admin' => UserRole::ADMIN,
                'employee' => UserRole::EMPLOYEE,
                'user' => UserRole::USER,
                default => null,
            };

            if ($roleEnum) {
                $query->where('role', $roleEnum);
            }
        }

        // Búsqueda
        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Cargar relaciones necesarias
        $query->with('employee');

        $users = $query->orderBy('name')->get();

        // Verificar si es AJAX
        $isAjax = $request->ajax() ||
            $request->wantsJson() ||
            $request->header('X-Requested-With') === 'XMLHttpRequest' ||
            strtolower($request->header('X-Requested-With') ?? '') === 'xmlhttprequest' ||
            $request->get('ajax') === '1';

        if ($isAjax && $request->get('partial') === 'tabla') {
            // Retornar solo la tabla como JSON para actualización parcial
            return response()->json([
                'html' => view('admin.usuarios.tabla', [
                    'users' => $users,
                    'role' => $role,
                ])->render(),
            ]);
        }

        if ($isAjax) {
            // Retornar vista completa con tabs como HTML directo (no JSON)
            return view('admin.usuarios.index', [
                'users' => $users,
                'activeRole' => $role,
                'search' => $search,
            ]);
        }

        return view('admin.usuarios.index', [
            'users' => $users,
            'activeRole' => $role,
            'search' => $search,
        ]);
    }

    /**
     * Display the specified user.
     */
    public function show(User $user, Request $request): View|RedirectResponse
    {
        $authUser = Auth::user();

        if (! $authUser || ! $authUser->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        // Cargar relaciones
        $user->load('employee');

        $isAjax = $request->ajax() ||
            $request->wantsJson() ||
            $request->header('X-Requested-With') === 'XMLHttpRequest' ||
            strtolower($request->header('X-Requested-With') ?? '') === 'xmlhttprequest' ||
            $request->get('ajax') === '1';

        if (! $isAjax) {
            return redirect()->route('admin.usuarios.index');
        }

        return view('admin.usuarios.show', [
            'user' => $user,
        ]);
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user, Request $request): View|RedirectResponse
    {
        $authUser = Auth::user();

        if (! $authUser || ! $authUser->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        // Cargar relaciones
        $user->load('employee');

        $isAjax = $request->ajax() ||
            $request->wantsJson() ||
            $request->header('X-Requested-With') === 'XMLHttpRequest' ||
            strtolower($request->header('X-Requested-With') ?? '') === 'xmlhttprequest' ||
            $request->get('ajax') === '1';

        if (! $isAjax) {
            return redirect()->route('admin.usuarios.index');
        }

        return view('admin.usuarios.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Show the form for editing professional profile.
     */
    public function editProfesional(User $user, Request $request): View|RedirectResponse
    {
        $authUser = Auth::user();

        if (! $authUser || ! $authUser->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        // Cargar relaciones
        $user->load('employee');

        $isAjax = $request->ajax() ||
            $request->wantsJson() ||
            $request->header('X-Requested-With') === 'XMLHttpRequest' ||
            strtolower($request->header('X-Requested-With') ?? '') === 'xmlhttprequest' ||
            $request->get('ajax') === '1';

        if (! $isAjax) {
            return redirect()->route('admin.usuarios.show', $user->id);
        }

        return view('especialista.perfil-profesional', [
            'user' => $user,
        ]);
    }

    /**
     * Update the specified user.
     */
    public function update(UpdateUserRequest $request, User $user): JsonResponse|RedirectResponse
    {
        $authUser = Auth::user();

        if (! $authUser || ! $authUser->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        $validated = $request->validated();

        $user->update([
            'name' => trim($validated['name']),
            'email' => trim(strtolower($validated['email'])),
            'phone' => isset($validated['phone']) ? trim($validated['phone']) : null,
        ]);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Usuario actualizado correctamente.',
            ]);
        }

        return back()->with('status', 'Usuario actualizado correctamente.');
    }

    /**
     * Toggle user status (activate/deactivate).
     */
    public function toggleStatus(User $user, Request $request): JsonResponse|RedirectResponse
    {
        $authUser = Auth::user();

        if (! $authUser || ! $authUser->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        // No permitir desactivarse a sí mismo
        if ($user->id === $authUser->id) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'error' => 'No puedes desactivar tu propia cuenta.',
                ], 403);
            }

            return back()->withErrors(['error' => 'No puedes desactivar tu propia cuenta.']);
        }

        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);

        // Si se desactiva el usuario, invalidar todas sus sesiones activas
        if ($newStatus === 'inactive') {
            // Invalidar todas las sesiones del usuario si la tabla de sesiones existe
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('sessions')) {
                    \Illuminate\Support\Facades\DB::table('sessions')
                        ->where('user_id', $user->id)
                        ->delete();
                }
            } catch (\Exception $e) {
                // Si hay error al acceder a la tabla de sesiones, continuar
                \Log::warning('No se pudo invalidar sesiones del usuario: '.$e->getMessage());
            }
        }

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Estado del usuario actualizado correctamente.',
                'status' => $newStatus,
            ]);
        }

        return back()->with('status', 'Estado del usuario actualizado correctamente.');
    }

    /**
     * Change user role.
     */
    public function changeRole(ChangeUserRoleRequest $request, User $user): JsonResponse|RedirectResponse
    {
        $authUser = Auth::user();

        if (! $authUser || ! $authUser->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        // No permitir cambiar el rol de sí mismo
        if ($user->id === $authUser->id) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'error' => 'No puedes cambiar tu propio rol.',
                ], 403);
            }

            return back()->withErrors(['error' => 'No puedes cambiar tu propio rol.']);
        }

        $validated = $request->validated();
        $roleEnum = UserRole::from($validated['role']);

        $user->update(['role' => $roleEnum]);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Rol del usuario actualizado correctamente.',
                'role' => $roleEnum->value,
                'role_label' => $roleEnum->label(),
            ]);
        }

        return back()->with('status', 'Rol del usuario actualizado correctamente.');
    }

    /**
     * Download user information as PDF.
     */
    public function download(User $user): View
    {
        $authUser = Auth::user();

        if (! $authUser || ! $authUser->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        // Cargar relaciones
        $user->load('employee');

        return view('pdf.user', [
            'user' => $user,
            'date' => now()->format('d/m/Y H:i:s'),
            'location' => \App\Models\ClinicSetting::get('clinic_name', 'Clínica de Salud Mental'),
        ]);
    }

    /**
     * Download list of users by role.
     */
    public function downloadList(Request $request): View
    {
        $authUser = Auth::user();

        if (! $authUser || ! $authUser->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        $role = $request->get('role', 'all');

        $query = User::query();

        // Filtrar por rol si se especifica
        if ($role !== 'all') {
            $roleEnum = match ($role) {
                'admin' => UserRole::ADMIN,
                'employee' => UserRole::EMPLOYEE,
                'user' => UserRole::USER,
                default => null,
            };

            if ($roleEnum) {
                $query->where('role', $roleEnum);
            }
        }

        $users = $query->with('employee')->orderBy('name')->get();

        $roleLabel = match ($role) {
            'admin' => 'Administradores',
            'employee' => 'Terapeutas',
            'user' => 'Visitantes',
            default => 'Todos los Usuarios',
        };

        return view('pdf.users-list', [
            'users' => $users,
            'role' => $role,
            'roleLabel' => $roleLabel,
            'date' => now()->format('d/m/Y H:i:s'),
            'location' => \App\Models\ClinicSetting::get('clinic_name', 'Clínica de Salud Mental'),
        ]);
    }
}
