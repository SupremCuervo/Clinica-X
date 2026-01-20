<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VisitanteController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        if (! $user || ! $user->isUser()) {
            abort(403, 'No autorizado');
        }

        return view('Main-User', [
            'user' => $user,
        ]);
    }

    public function ayuda(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isUser()) {
            abort(403, 'No autorizado');
        }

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

        // Cargar contenido de ayuda desde BD
        $contents = \App\Models\HelpContent::where('is_active', true)
            ->orderBy('content_order')
            ->get();

        return view('visitante.ayuda', [
            'contents' => $contents,
        ]);
    }
}
