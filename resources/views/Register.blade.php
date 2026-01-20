<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/font-awesome/css/all.min.css') }}">
    @vite(['resources/css/Access.css', 'resources/js/app.js'])
</head>
<body>
    <div class="section-title">
        <div class="logo-title">
            <div class="logo-icon">
                @php
                    $registerLogo = App\Models\ClinicSetting::getImage('register_logo');
                @endphp
                @if($registerLogo)
                    <img src="{{ $registerLogo }}" alt="Logo Clínica" style="width: 100%; height: 100% border-radius: 50%; object-fit: cover;">
                @else
                    <i class="fa-solid fa-house-medical-flag"></i>
                @endif
            </div>
            <div class="tittle-container">
                <h2 class="title-text-hospital">{{ App\Models\ClinicSetting::get('register_name', 'Clinica') }}</h2>
            </div>
        </div>
        <h3 class="description">{{ App\Models\ClinicSetting::get('register_description', 'Página donde se registra el usuario para acceder a la página web de la clinica') }}</h3>
        <!--<div class="register-google">
            <h2 class="continue-google">Continuar con google</h2>
            <button class="google-button"><i class="fab fa-google"></i></button>
        </div>-->
    </div>
    <div class="register-form">
        <h1 class="register-title">Registrarse</h1>
        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <p class="username-text">Usuario</p>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nombre del usuario" class="username-input" required>
            <p class="email-text">Correo Electrónico</p>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Ingresa tu Correo Electrónico" class="email-input" required>
            <p class="password-text">Contraseña</p>
            <input type="password" name="password" placeholder="Ingresa la contraseña" class="password-input" required>
            <p class="password-text">Confirmar Contraseña</p>
            <input type="password" name="password_confirmation" placeholder="Confirma la contraseña" class="password-input" required>
            <div class="current-user">
                <p class="current-user-text">¿Ya tienes cuenta?</p>
                <a href="{{ route('login') }}" class="current-user-link">Iniciar Sesión</a>
            </div>

            
            <div class="register-access">
                <button type="submit" class="register-button">Registrarse</button>
            </div>
            
        </form>
    </div>
</body>
</html>