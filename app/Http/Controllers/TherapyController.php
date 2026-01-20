<?php

namespace App\Http\Controllers;

use App\Models\Therapy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TherapyController extends Controller
{
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $request->header('X-Requested-With') === 'XMLHttpRequest' ||
                  strtolower($request->header('X-Requested-With') ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        // Para administradores vía AJAX, mostrar todas las terapias (incluyendo inactivas)
        if ($isAjax) {
            $therapies = Therapy::orderBy('name')->get();

            return view('admin.transparencia.tratamientos', [
                'therapies' => $therapies,
            ]);
        }

        // Comportamiento original
        $therapies = Therapy::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('therapies.index', [
            'therapies' => $therapies,
        ]);
    }

    public function store(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $validated['created_by'] = $user->id;
        $validated['updated_by'] = $user->id;
        $validated['is_active'] = $request->boolean('is_active', true);

        // Manejar carga de imagen
        if ($request->hasFile('image')) {
            // Eliminar imagen anterior si existe
            $validated['image_path'] = $request->file('image')->store('therapies', 'public');
        }

        // Remover 'image' del array ya que no es un campo de la base de datos
        unset($validated['image']);

        Therapy::create($validated);

        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Terapia creada correctamente.',
            ]);
        }

        return back()->with('status', 'Terapia creada correctamente.');
    }

    public function update(Request $request, Therapy $therapy): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['updated_by'] = $user->id;

        // Manejar carga de imagen
        if ($request->hasFile('image')) {
            // Eliminar imagen anterior si existe
            if ($therapy->image_path) {
                Storage::disk('public')->delete($therapy->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('therapies', 'public');
        }

        // Remover 'image' del array ya que no es un campo de la base de datos
        unset($validated['image']);

        $therapy->update($validated);

        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Terapia actualizada correctamente.',
            ]);
        }

        return back()->with('status', 'Terapia actualizada correctamente.');
    }

    public function destroy(Therapy $therapy): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        $therapy->delete();

        if (request()->expectsJson() || request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Terapia eliminada correctamente.',
            ]);
        }

        return back()->with('status', 'Terapia eliminada correctamente.');
    }
}
