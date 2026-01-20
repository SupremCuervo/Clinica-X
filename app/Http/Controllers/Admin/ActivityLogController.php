<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of activity logs.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        // Verificar si es AJAX
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $request->header('X-Requested-With') === 'XMLHttpRequest' ||
                  strtolower($request->header('X-Requested-With') ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if (! $isAjax) {
            return redirect()->route('administrador');
        }

        // Filtros
        $userId = $request->get('user_id');
        $action = $request->get('action');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $limit = (int) $request->get('limit', 50);

        // Construir query
        $query = ActivityLog::with('user')
            ->orderBy('created_at', 'desc');

        // Filtrar por usuario
        if ($userId) {
            $query->where('user_id', $userId);
        }

        // Filtrar por acción
        if ($action) {
            $query->where('action', 'like', "%{$action}%");
        }

        // Filtrar por fecha desde
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        // Filtrar por fecha hasta
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // Limitar resultados
        $activities = $query->limit($limit)->get();

        // Obtener usuarios para el filtro
        $users = \App\Models\User::orderBy('name')->get(['id', 'name', 'email']);

        // Obtener acciones únicas para el filtro
        $actions = ActivityLog::distinct()
            ->orderBy('action')
            ->pluck('action')
            ->filter()
            ->values();

        return view('admin.actividad.index', [
            'activities' => $activities,
            'users' => $users,
            'actions' => $actions,
            'filters' => [
                'user_id' => $userId,
                'action' => $action,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'limit' => $limit,
            ],
        ]);
    }
}
