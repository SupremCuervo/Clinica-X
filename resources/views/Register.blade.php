<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/Access.css', 'resources/js/app.js'])
</head>
<body>
    <div class="section-title">
        <div class="logo-title">
            <div class="logo-icon">
                <i class="fa-solid fa-house-medical-flag"></i>
            </div>
            <div class="tittle-container">
                <h1 class="title-text">Clinica</h1>
                <h2 class="title-text-hospital">X</h2>
            </div>
        </div>
        <h3 class="description">Página donde se registra el usuario para acceder a la página web de la clinica
            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Adipisci voluptatum ipsam, sit aut
        </h3>
        <div class="register-google">
            <h2 class="continue-google">Continuar con google</h2>
            <button class="google-button"><i class="fab fa-google"></i></button>
        </div>
    </div>
    <div class="register-form">
        <h1 class="register-title">Registrarse</h1>
        @if (session('error'))
            <div style="color: red; margin-bottom: 1rem; padding: 10px; background: #ffe6e6; border-radius: 5px;">
                <p>{{ session('error') }}</p>
            </div>
        @endif
        @if ($errors->any())
            <div style="color: red; margin-bottom: 1rem; padding: 10px; background: #ffe6e6; border-radius: 5px;">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        @if (session('status'))
            <div style="color: green; margin-bottom: 1rem; padding: 10px; background: #e6ffe6; border-radius: 5px;">
                <p>{{ session('status') }}</p>
            </div>
        @endif
        <form action="{{ route('register.store') }}" method="POST" id="registerForm">
            @csrf
            <p class="username-text">Nombre de Usuario</p>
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