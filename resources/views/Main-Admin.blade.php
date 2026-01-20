<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Administrador</title>
    <link rel="stylesheet" href="{{ asset('css/font-awesome/css/all.min.css') }}">
    @vite(['resources/css/Main-Admin.css', 'resources/js/Main-Admin.js'])
</head>
<body>
    <div class="status-bar" style="background: {{ App\Models\ClinicSetting::getColor('color_status_bar', '#3E5C76') }};">
        <div class="bar-logo">
            <div class="logo-icon-bar">
                @php
                    $clinicLogo = App\Models\ClinicSetting::getImage('clinic_logo');
                @endphp
                @if($clinicLogo)
                    <img src="{{ $clinicLogo }}" alt="Logo Clínica" class="logo-main-image" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                @else
                    <i class="fa-solid fa-house-medical-flag logo-main"></i>
                @endif
            </div>
            <div class="tittle-container">
                <h1 class="title-text">{{ App\Models\ClinicSetting::get('clinic_name', 'Clinica X') }}</h1>
            </div>
        </div>
        <div class="bar-user">
            <div class="bar-user-icon">
                <a href="#personal" class="bar-link-image">
                    @if($user->profile_image)
                        <img src="{{ $user->profile_photo_url ?? asset('storage/' . $user->profile_image) }}" alt="{{ $user->name }}" class="user-image">
                    @else
                        <i class="fa-solid fa-user user-icon"></i>
                    @endif
                </a>
                
            </div>
            <div class="bar-user-name">
                <a href="#personal" class="username bar-link-text">{{ $user->name ?? 'Administrador' }}</a>
            </div>
        </div>
        <div class="bar-exit">
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="button-exit">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>
    <div class="actions">
        <div class="menu-principal" style="background: {{ App\Models\ClinicSetting::getColor('color_principal_actions', '#89b4f8') }};">
            <ul class="principal-actions">
                <div class="principal-option">
                    <a href="#personal" class="principal-navegation principal-active">
                        <div class="img-principal-option">
                            <i class="fa-solid fa-user icon-personal icon-menu-principal"></i>
                        </div>
                        Personal
                        <div class="principal-menu-selection principal-active"></div>
                    </a>
                </div> 
                <div class="principal-option">
                    <a href="#" class="principal-navegation">
                        <div class="img-principal-option">
                            <i class="fa-solid fa-book icon-consultar icon-menu-principal"></i>
                        </div>
                        Usuarios
                        <div class="principal-menu-selection"></div>
                    </a>
                </div>
                <div class="principal-option">
                    <a href="#" class="principal-navegation">
                        <div class="img-principal-option">
                            <i class="fa-solid fa-envelope icon-transparencia icon-menu-principal"></i>
                        </div>
                        Mensajes
                        <div class="principal-menu-selection"></div>
                    </a>
                </div>
                <div class="principal-option">
                    <a href="#" class="principal-navegation">
                        <div class="img-principal-option">
                            <i class="fa-solid fa-hand-holding-hand icon-transparencia icon-menu-principal"></i>
                        </div>
                        Transparencia
                        <div class="principal-menu-selection"></div>
                    </a>
                </div>
                <div class="principal-option">
                    <a href="#" class="principal-navegation">
                        <div class="img-principal-option">
                            <i class="fa-solid fa-circle-question icon-contacto icon-menu-principal"></i>
                        </div>
                        Ayuda
                        <div class="principal-menu-selection"></div>
                    </a>
                </div>
                <div class="principal-option">
                    <a href="#clinica" class="principal-navegation">
                        <div class="img-principal-option">
                            <i class="fa-solid fa-hospital icon-clinica icon-menu-principal"></i>
                        </div>
                        Clínica
                        <div class="principal-menu-selection"></div>
                    </a>
                </div>
            </ul>
        </div>
        <div class="container">
            <div class="sub-menu" style="background: {{ App\Models\ClinicSetting::getColor('color_sub_menu', '#A8C5D4') }};">
                <ul class="submen-actions">
                    <a href="#submenu1" class="submen-option primero">Perfil</a>
                </ul>
                <div class="search">
                    <button class="search-button">
                        <i class="fa-solid fa-search"></i>
                    </button>
                    <input type="text" class="search-input" placeholder="Buscar">
                    <button class="search-cancel">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="contains">
                <div style="display: none;">
                    @include('partials.perfil-administrador')
                </div>
                <div class="contenedor-bienvenida">
                    <div class="contenedor-info-bienvenida">
                        <div class="titulos">
                            <h1 class="Bienvenida1">Bienvenido{{ $user->name ? ', ' . $user->name : '' }} a </h1>
                            <h2 class="Bienvenida2">{{ App\Models\ClinicSetting::get('clinic_name', 'Clinica X') }}</h2>
                        </div>  

                        <p class="TextN">Se responsable con el uso para que {{ App\Models\ClinicSetting::get('clinic_name', 'Clinica X') }} prospere.</p>
                        <h1 class="Titulo1">¿Que deseas hacer primero?</h1>
                        <h2 class="Subtitulo1">Primeras acciones que podrias tomar si es que accedes por primera vez</h2>
                        <div class="navegacion">
                            <button class="Boton1 ver">Ver Usuarios</button>
                            <button class="Boton1 contactar">Contactar Terapeutas</button>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</body>
</html>