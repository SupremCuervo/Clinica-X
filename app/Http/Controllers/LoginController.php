<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
	public function show(): View
	{
		return view('Login');
	}

	public function store(LoginRequest $request): RedirectResponse
	{
		$credentials = $request->only('email', 'password');

		if (Auth::attempt($credentials, $request->boolean('remember'))) {
			$request->session()->regenerate();

			return redirect()->route('main-user');
		}

		return back()->withErrors([
			'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
		])->onlyInput('email');
	}

	public function destroy(): RedirectResponse
	{
		Auth::logout();

		request()->session()->invalidate();
		request()->session()->regenerateToken();

		return redirect()->route('login');
	}
}
