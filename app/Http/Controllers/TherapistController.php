<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TherapistController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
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

        $query = $request->get('q', '');

        $especialistas = User::where('role', UserRole::EMPLOYEE)
            ->with('employee');

        if (! empty($query)) {
            $especialistas->where('name', 'like', "%{$query}%");
        }

        $especialistas = $especialistas->orderBy('name')->get();

        return view('visitante.terapeutas', [
            'especialistas' => $especialistas,
            'query' => $query,
        ]);
    }
}
