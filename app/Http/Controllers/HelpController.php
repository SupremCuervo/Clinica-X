<?php

namespace App\Http\Controllers;

use App\Models\HelpContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HelpController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        // Para administradores - vista de edición
        if ($user && $user->isAdministrator()) {
            $isAjax = $request->ajax() ||
                      $request->wantsJson() ||
                      $request->header('X-Requested-With') === 'XMLHttpRequest' ||
                      strtolower($request->header('X-Requested-With') ?? '') === 'xmlhttprequest' ||
                      $request->get('ajax') === '1';

            if ($isAjax) {
                // Obtener todos los contenidos (incluyendo inactivos) para administración
                $contents = HelpContent::orderBy('content_order')->get() ?? collect();

                return view('admin.ayuda.editar', [
                    'contents' => $contents,
                ]);
            }

            // Si no es AJAX, redirigir a la página principal
            return redirect()->route('administrador');
        }

        // Para visitantes, terapeutas y otros - vista de lectura
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $request->header('X-Requested-With') === 'XMLHttpRequest' ||
                  strtolower($request->header('X-Requested-With') ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if (! $isAjax) {
            if ($user && $user->isEmployee()) {
                return redirect()->route('terapeuta');
            }
            if ($user && $user->isUser()) {
                return redirect()->route('visitante');
            }
        }

        // Obtener contenido de ayuda activo desde BD
        $contents = HelpContent::where('is_active', true)
            ->orderBy('content_order')
            ->get() ?? collect();

        return view('visitante.ayuda', [
            'contents' => $contents,
        ]);
    }

    public function store(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        $validated = $request->validate([
            'content_type' => 'required|in:description,contact',
            'content_order' => 'required|integer',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
        ]);

        $validated['created_by'] = $user->id;
        $validated['updated_by'] = $user->id;
        $validated['is_active'] = $request->boolean('is_active', true);

        HelpContent::create($validated);

        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Contenido creado correctamente.',
            ]);
        }

        return back()->with('status', 'Contenido creado correctamente.');
    }

    public function update(Request $request, HelpContent $helpContent): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        $validated = $request->validate([
            'content_type' => 'sometimes|in:description,contact',
            'content_order' => 'sometimes|integer',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['updated_by'] = $user->id;

        $helpContent->update($validated);

        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Contenido actualizado correctamente.',
            ]);
        }

        return back()->with('status', 'Contenido actualizado correctamente.');
    }

    public function destroy(HelpContent $helpContent): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        $helpContent->delete();

        if (request()->expectsJson() || request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Contenido eliminado correctamente.',
            ]);
        }

        return back()->with('status', 'Contenido eliminado correctamente.');
    }
}
