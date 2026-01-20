<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateEmailRequest;
use App\Http\Requests\UpdatePhoneRequest;
use App\Http\Requests\UpdatePhotoRequest;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show the user's profile
     */
    public function show(): View
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'No autorizado');
        }

        return view('profile.show', [
            'user' => $user,
        ]);
    }

    /**
     * Update profile photo
     */
    public function updatePhoto(UpdatePhotoRequest $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'No autorizado');
        }

        // Delete old photo if exists
        if ($user->profile_image) {
            Storage::disk('public')->delete($user->profile_image);
        }

        // Store new photo
        $path = $request->file('photo')->store('profile-photos', 'public');

        $user->update([
            'profile_image' => $path,
        ]);

        // Recargar el usuario desde la base de datos para obtener los datos actualizados
        $user->refresh();

        // Redirigir según el rol del usuario para recargar la página completa
        return match ($user->role->value) {
            'admin' => redirect()->route('administrador')->with('status', 'Foto de perfil actualizada correctamente.'),
            'employee' => redirect()->route('terapeuta')->with('status', 'Foto de perfil actualizada correctamente.'),
            'user' => redirect()->route('visitante')->with('status', 'Foto de perfil actualizada correctamente.'),
            default => back()->with('status', 'Foto de perfil actualizada correctamente.'),
        };
    }

    /**
     * Delete profile photo
     */
    public function deletePhoto(): RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'No autorizado');
        }

        if ($user->profile_image) {
            Storage::disk('public')->delete($user->profile_image);
            $user->update(['profile_image' => null]);
        }

        // Recargar el usuario desde la base de datos
        $user->refresh();

        // Redirigir según el rol del usuario para recargar la página completa
        return match ($user->role->value) {
            'admin' => redirect()->route('administrador')->with('status', 'Foto de perfil eliminada correctamente.'),
            'employee' => redirect()->route('terapeuta')->with('status', 'Foto de perfil eliminada correctamente.'),
            'user' => redirect()->route('visitante')->with('status', 'Foto de perfil eliminada correctamente.'),
            default => back()->with('status', 'Foto de perfil eliminada correctamente.'),
        };
    }

    /**
     * Update profile information (name)
     */
    public function updateInfo(UpdateProfileRequest $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'No autorizado');
        }

        $updateData = [
            'name' => trim($request->name),
        ];

        // Actualizar email si viene en el request
        if ($request->has('email')) {
            $request->validate([
                'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            ]);
            $updateData['email'] = trim(strtolower($request->email));
        }

        // Actualizar phone si viene en el request
        if ($request->has('phone')) {
            $updateData['phone'] = trim($request->phone);
        }

        $user->update($updateData);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json(['message' => 'Información actualizada correctamente.']);
        }

        // Redirigir según el rol del usuario
        return match ($user->role->value) {
            'admin' => redirect()->route('administrador')->with('status', 'Información actualizada correctamente.'),
            'employee' => redirect()->route('terapeuta')->with('status', 'Información actualizada correctamente.'),
            'user' => redirect()->route('visitante')->with('status', 'Información actualizada correctamente.'),
            default => back()->with('status', 'Información actualizada correctamente.'),
        };
    }

    /**
     * Update email
     */
    public function updateEmail(UpdateEmailRequest $request)
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'No autorizado');
        }

        $user->update([
            'email' => trim(strtolower($request->email)),
        ]);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json(['message' => 'Correo electrónico actualizado correctamente.']);
        }

        return back()->with('status', 'Correo electrónico actualizado correctamente.');
    }

    /**
     * Update phone
     */
    public function updatePhone(UpdatePhoneRequest $request)
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'No autorizado');
        }

        $user->update([
            'phone' => trim($request->phone),
        ]);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json(['message' => 'Número telefónico actualizado correctamente.']);
        }

        return back()->with('status', 'Número telefónico actualizado correctamente.');
    }
}
