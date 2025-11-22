<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitante</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/Main.css', 'resources/js/Main-User.js'])
</head>
<body>
    <div class="status-bar">
        <div class="bar-logo">
            <div class="logo-icon-bar">
                <i class="fa-solid fa-house-medical-flag logo-main"></i>
            </div>
            <div class="tittle-container">
                <h1 class="title-text">Clinica X</h1>
            </div>
        </div>
        <div class="bar-user">
            <div class="bar-user-icon">
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="bar-user-name">
                <p class="username">{{ $user->name }}</p>
            </div>
        </div>
        <div class="bar-exit">
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="button-salir" style="background: none; border: none; cursor: pointer; color: inherit; font: inherit;">Salir</button>
            </form>
        </div>
    </div>
</body>
</html>