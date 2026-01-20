<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function show(): View
    {
        return view('Register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        // Sanitizar datos antes de crear usuario
        $user = User::create([
            'name' => trim($request->name),
            'email' => trim(strtolower($request->email)),
            'password' => Hash::make($request->password),
            'role' => UserRole::USER,
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        Auth::login($user);

        return redirect()->route('visitante');
    }
}
