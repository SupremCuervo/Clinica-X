<?php

namespace App\Http\Controllers;

use App\Models\Therapy;
use App\Models\TransparencyContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TransparencyController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        // Verificar si es usuario visitante
        $user = Auth::user();

        if ($user && $user->isUser()) {
            // Si no es una petición AJAX, redirigir a la página principal
            $xRequestedWith = $request->header('X-Requested-With');
            $isAjax = $request->ajax() ||
                      $request->wantsJson() ||
                      $xRequestedWith === 'XMLHttpRequest' ||
                      strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                      $request->get('ajax') === '1';

            if (! $isAjax) {
                return redirect()->route('visitante');
            }

            $activeTab = $request->get('tab', 'informacion');
            $query = $request->get('q', '');

            // Obtener contenido de transparencia desde BD
            $contents = TransparencyContent::where('is_active', true)
                ->orderBy('content_order')
                ->get();

            // Obtener terapias (usando Therapy en lugar de Treatment)
            $therapiesQuery = Therapy::where('is_active', true);
            if (! empty($query)) {
                $therapiesQuery->where('name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%");
            }
            $therapies = $therapiesQuery->orderBy('name')->get();

            return view('visitante.transparencia', [
                'activeTab' => $activeTab,
                'contents' => $contents,
                'therapies' => $therapies,
                'query' => $query,
            ]);
        }

        // Para administradores
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $request->header('X-Requested-With') === 'XMLHttpRequest' ||
                  strtolower($request->header('X-Requested-With') ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        $tab = $request->get('tab', 'informacion');

        if ($isAjax && $tab === 'informacion') {
            // Obtener todos los contenidos (incluyendo inactivos) para administración
            $contents = TransparencyContent::orderBy('content_order')->get();

            return view('admin.transparencia.informacion', [
                'contents' => $contents,
            ]);
        }

        // Comportamiento original para no-AJAX
        $contents = TransparencyContent::where('is_active', true)
            ->orderBy('content_order')
            ->get();

        return view('transparency.index', [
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
            'content_type' => 'required|in:title,subtitle1,subtitle2,paragraph,image',
            'content_order' => 'required|integer',
            'title' => 'nullable|string|max:255',
            'subtitle1' => 'nullable|string|max:255',
            'subtitle2' => 'nullable|string|max:255',
            'paragraph' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $validated['created_by'] = $user->id;
        $validated['updated_by'] = $user->id;
        $validated['is_active'] = $request->boolean('is_active', true);

        // Manejar carga de imagen
        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('transparency', 'public');
        }

        // Remover 'image' del array ya que no es un campo de la base de datos
        unset($validated['image']);

        TransparencyContent::create($validated);

        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Contenido creado correctamente.',
            ]);
        }

        return back()->with('status', 'Contenido creado correctamente.');
    }

    public function update(Request $request, TransparencyContent $content): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        $validated = $request->validate([
            'content_type' => 'sometimes|in:title,subtitle1,subtitle2,paragraph,image',
            'content_order' => 'sometimes|integer',
            'title' => 'nullable|string|max:255',
            'subtitle1' => 'nullable|string|max:255',
            'subtitle2' => 'nullable|string|max:255',
            'paragraph' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['updated_by'] = $user->id;

        // Manejar carga de imagen
        if ($request->hasFile('image')) {
            // Eliminar imagen anterior si existe
            if ($content->image_path) {
                Storage::disk('public')->delete($content->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('transparency', 'public');
        }

        // Remover 'image' del array ya que no es un campo de la base de datos
        unset($validated['image']);

        $content->update($validated);

        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Contenido actualizado correctamente.',
            ]);
        }

        return back()->with('status', 'Contenido actualizado correctamente.');
    }

    public function destroy(TransparencyContent $content): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        $content->delete();

        if (request()->expectsJson() || request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Contenido eliminado correctamente.',
            ]);
        }

        return back()->with('status', 'Contenido eliminado correctamente.');
    }
}
