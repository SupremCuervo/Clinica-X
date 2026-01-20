<?php

namespace App\Http\Controllers;

use App\Models\ClinicSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdministradorController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        // Cargar relación employee si existe
        $user->load('employee');

        return view('Main-Admin', [
            'user' => $user,
        ]);
    }

    public function ayuda(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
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
            return redirect()->route('administrador');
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

        if (! $user || ! $user->isAdministrator()) {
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
            return redirect()->route('administrador');
        }

        // Cargar información profesional si existe
        $user->load('employee');
        $employee = $user->employee;

        return view('admin.profesional', [
            'user' => $user,
            'employee' => $employee,
        ]);
    }

    public function clinic(Request $request): View|RedirectResponse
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

        if (! $isAjax) {
            return redirect()->route('administrador');
        }

        return view('admin.clinica.index');
    }

    public function clinicLogin(Request $request): View|RedirectResponse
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

        if (! $isAjax) {
            return redirect()->route('administrador');
        }

        return view('admin.clinica.login');
    }

    public function updateClinic(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        // Manejar subida de logo si existe
        if ($request->hasFile('clinic_logo')) {
            $file = $request->file('clinic_logo');
            $path = $file->store('clinic-logos', 'public');

            // Eliminar logo anterior si existe
            $oldLogo = ClinicSetting::get('clinic_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            ClinicSetting::set('clinic_logo', $path, 'image');
        }

        $validated = $request->validate([
            'clinic_name' => 'nullable|string|max:255',
            'clinic_description' => 'nullable|string',
            'color_status_bar' => 'nullable|string|regex:/^#?[A-Fa-f0-9]{6}$/',
            'color_principal_actions' => 'nullable|string|regex:/^#?[A-Fa-f0-9]{6}$/',
            'color_sub_menu' => 'nullable|string|regex:/^#?[A-Fa-f0-9]{6}$/',
        ]);

        if (isset($validated['clinic_name'])) {
            ClinicSetting::set('clinic_name', $validated['clinic_name'], 'text');
        }

        if (isset($validated['clinic_description'])) {
            ClinicSetting::set('clinic_description', $validated['clinic_description'], 'description');
        }

        if (isset($validated['color_status_bar'])) {
            $color = $validated['color_status_bar'];
            if (! str_starts_with($color, '#')) {
                $color = '#'.$color;
            }
            ClinicSetting::set('color_status_bar', $color, 'color');
        }

        if (isset($validated['color_principal_actions'])) {
            $color = $validated['color_principal_actions'];
            if (! str_starts_with($color, '#')) {
                $color = '#'.$color;
            }
            ClinicSetting::set('color_principal_actions', $color, 'color');
        }

        if (isset($validated['color_sub_menu'])) {
            $color = $validated['color_sub_menu'];
            if (! str_starts_with($color, '#')) {
                $color = '#'.$color;
            }
            ClinicSetting::set('color_sub_menu', $color, 'color');
        }

        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $request->header('X-Requested-With') === 'XMLHttpRequest' ||
                  strtolower($request->header('X-Requested-With') ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if ($isAjax) {
            return redirect()->route('admin.clinica', ['ajax' => 1])->with('success', 'Configuración actualizada correctamente.');
        }

        return redirect()->route('admin.clinica')->with('success', 'Configuración actualizada correctamente.');
    }

    public function updateClinicLogin(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        // Manejar subida de logo si existe
        if ($request->hasFile('login_logo')) {
            $file = $request->file('login_logo');
            $path = $file->store('clinic-logos', 'public');

            // Eliminar logo anterior si existe
            $oldLoginLogo = ClinicSetting::get('login_logo');
            if ($oldLoginLogo && Storage::disk('public')->exists($oldLoginLogo)) {
                Storage::disk('public')->delete($oldLoginLogo);
            }
            ClinicSetting::set('login_logo', $path, 'image');
            ClinicSetting::set('register_logo', $path, 'image');
        }

        $validated = $request->validate([
            'login_name' => 'nullable|string|max:255',
            'login_description' => 'nullable|string',
        ]);

        if (isset($validated['login_name'])) {
            ClinicSetting::set('login_name', $validated['login_name'], 'text');
            ClinicSetting::set('register_name', $validated['login_name'], 'text');
        }

        if (isset($validated['login_description'])) {
            ClinicSetting::set('login_description', $validated['login_description'], 'description');
            ClinicSetting::set('register_description', $validated['login_description'], 'description');
        }

        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $request->header('X-Requested-With') === 'XMLHttpRequest' ||
                  strtolower($request->header('X-Requested-With') ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if ($isAjax) {
            return redirect()->route('admin.clinica.login', ['ajax' => 1])->with('success', 'Configuración de login/registro actualizada correctamente.');
        }

        return redirect()->route('admin.clinica.login')->with('success', 'Configuración de login/registro actualizada correctamente.');
    }

    public function uploadLogo(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isAdministrator()) {
            abort(403, 'No autorizado');
        }

        $validated = $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'logo_type' => 'required|in:clinic,login',
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $path = $file->store('clinic-logos', 'public');

            if ($validated['logo_type'] === 'clinic') {
                // Eliminar logo anterior si existe
                $oldLogo = ClinicSetting::get('clinic_logo');
                if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }
                ClinicSetting::set('clinic_logo', $path, 'image');
            } else {
                // Para login, actualizar tanto login_logo como register_logo
                $oldLoginLogo = ClinicSetting::get('login_logo');
                if ($oldLoginLogo && Storage::disk('public')->exists($oldLoginLogo)) {
                    Storage::disk('public')->delete($oldLoginLogo);
                }
                ClinicSetting::set('login_logo', $path, 'image');
                ClinicSetting::set('register_logo', $path, 'image');
            }

            return redirect()->back()->with('success', 'Logo subido correctamente.');
        }

        return redirect()->back()->with('error', 'Error al subir el logo.');
    }
}
