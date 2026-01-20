<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Cambiar Contraseña</title>
	<link rel="stylesheet" href="{{ asset('css/font-awesome/css/all.min.css') }}">
	@vite(['resources/css/Access.css', 'resources/js/app.js'])
</head>
<body>
	<div class="section-title">
		<div class="logo-title">
			<div class="logo-icon">
				@php
					$loginLogo = App\Models\ClinicSetting::getImage('login_logo');
				@endphp
				@if($loginLogo)
					<img src="{{ $loginLogo }}" alt="Logo Clínica" style="width: 100%; height: 100% border-radius: 50%; object-fit: cover;">
				@else
					<i class="fa-solid fa-house-medical-flag"></i>
				@endif
			</div>
			<div class="tittle-container">
				<h2 class="title-text-hospital">{{ App\Models\ClinicSetting::get('login_name', 'Clinica') }}</h2>
			</div>
		</div>
		<h3 class="description">{{ App\Models\ClinicSetting::get('login_description', 'Página donde se inicia sesión para acceder a la página web de la clinica') }}</h3>
		<div class="login-google">
			<h2 class="continue-google">Continuar con google</h2>
			<button class="google-button"><i class="fab fa-google"></i></button>
		</div>
	</div>
	<div class="login-form">
		<h1 class="login-title">Cambiar Contraseña</h1>
		<form action="{{ route('password.reset.update') }}" method="POST">
			@csrf
			<input type="hidden" name="email" value="{{ $email }}">
			<input type="hidden" name="code" value="{{ $code }}">
			@if ($errors->any())
				<div style="color: red; margin-bottom: 1rem; padding: 10px; background: #ffe6e6; border-radius: 5px;">
					@foreach ($errors->all() as $error)
						<p>{{ $error }}</p>
					@endforeach
				</div>
			@endif
			@if (session('error'))
				<div style="color: red; margin-bottom: 1rem; padding: 10px; background: #ffe6e6; border-radius: 5px;">
					<p>{{ session('error') }}</p>
				</div>
			@endif
			<p class="password-text">Nueva Contraseña</p>
			<input type="password" name="password" placeholder="Ingresa tu nueva contraseña" class="password-input" required minlength="8">
			<p class="password-text">Confirmar Contraseña</p>
			<input type="password" name="password_confirmation" placeholder="Confirma tu nueva contraseña" class="password-input" required minlength="8">
			<p style="margin-top: 20px; font-size: 14px; color: #666;">La contraseña debe tener al menos 8 caracteres.</p>
			<div class="new-user">
				<p class="new-user-text">¿Recordaste tu contraseña?</p>
				<a href="{{ route('login') }}" class="new-user-link">Iniciar Sesión</a>
			</div>
			<div class="login-access">
				<button type="submit" class="login-button">Cambiar Contraseña</button>
			</div>
		</form>
	</div>
</body>
</html>

