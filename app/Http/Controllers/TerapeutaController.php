<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TerapeutaController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            abort(403, 'No autorizado');
        }

        // Cargar información profesional si existe
        $employee = $user->employee;

        return view('Main-Employee', [
            'user' => $user,
            'employee' => $employee,
        ]);
    }

    public function ayuda(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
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
            return redirect()->route('terapeuta');
        }

        // Cargar contenido de ayuda desde BD
        $contents = \App\Models\HelpContent::where('is_active', true)
            ->orderBy('content_order')
            ->get();

        return view('visitante.ayuda', [
            'contents' => $contents,
        ]);
    }

    public function profesional(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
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
            return redirect()->route('terapeuta');
        }

        // Cargar información profesional si existe
        $employee = $user->employee;

        return view('terapeuta.profesional', [
            'user' => $user,
            'employee' => $employee,
        ]);
    }
}
