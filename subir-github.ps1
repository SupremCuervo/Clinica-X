# Script para subir proyecto a GitHub
# Repositorio: https://github.com/JaredDiaz-art/Hospital_Terapia

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Subir Proyecto a GitHub" -ForegroundColor Cyan
Write-Host "  Hospital Terapia" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Verificar si Git está instalado
try {
    $gitVersion = git --version
    Write-Host "✓ Git encontrado: $gitVersion" -ForegroundColor Green
} catch {
    Write-Host "✗ Error: Git no está instalado o no está en el PATH" -ForegroundColor Red
    Write-Host "  Descarga Git de: https://git-scm.com/downloads" -ForegroundColor Yellow
    exit 1
}

Write-Host ""

# Solicitar nombre de la rama (o usar parámetro)
if ($args.Count -gt 0) {
    $nombreRama = $args[0]
    Write-Host "Nombre de rama recibido como parámetro: $nombreRama" -ForegroundColor Cyan
} else {
    $nombreRama = Read-Host "Ingresa el nombre de la rama (ej: desarrollo, feature-login, mi-rama)"
}

if ([string]::IsNullOrWhiteSpace($nombreRama)) {
    Write-Host "✗ Error: El nombre de la rama no puede estar vacío" -ForegroundColor Red
    Write-Host "  Uso: .\subir-github.ps1 nombre-rama" -ForegroundColor Yellow
    exit 1
}

Write-Host ""
Write-Host "Rama seleccionada: $nombreRama" -ForegroundColor Yellow
Write-Host ""

# Verificar si ya existe un repositorio Git
if (-not (Test-Path .git)) {
    Write-Host "Inicializando repositorio Git..." -ForegroundColor Yellow
    git init
    if ($LASTEXITCODE -ne 0) {
        Write-Host "✗ Error al inicializar Git" -ForegroundColor Red
        exit 1
    }
    Write-Host "✓ Repositorio Git inicializado" -ForegroundColor Green
} else {
    Write-Host "✓ Repositorio Git ya existe" -ForegroundColor Green
}

Write-Host ""

# Configurar remote
$remoteUrl = "https://github.com/JaredDiaz-art/Hospital_Terapia.git"
$remoteExists = git remote get-url origin 2>$null

if ($remoteExists) {
    Write-Host "Remote 'origin' ya existe: $remoteExists" -ForegroundColor Yellow
    $cambiarRemote = Read-Host "¿Deseas cambiarlo al repositorio Hospital_Terapia? (s/n)"
    if ($cambiarRemote -eq "s" -or $cambiarRemote -eq "S") {
        git remote set-url origin $remoteUrl
        Write-Host "✓ Remote actualizado" -ForegroundColor Green
    }
} else {
    Write-Host "Agregando remote 'origin'..." -ForegroundColor Yellow
    git remote add origin $remoteUrl
    if ($LASTEXITCODE -ne 0) {
        Write-Host "✗ Error al agregar remote" -ForegroundColor Red
        exit 1
    }
    Write-Host "✓ Remote agregado correctamente" -ForegroundColor Green
}

Write-Host ""

# Verificar estado actual
Write-Host "Verificando estado del repositorio..." -ForegroundColor Yellow
git status --short

Write-Host ""
# Si hay un segundo parámetro "auto", continuar automáticamente
if ($args.Count -gt 1 -and $args[1] -eq "auto") {
    $continuar = "s"
    Write-Host "Modo automático activado, continuando..." -ForegroundColor Cyan
} else {
    $continuar = Read-Host "¿Deseas continuar y subir los cambios? (s/n)"
}

if ($continuar -ne "s" -and $continuar -ne "S") {
    Write-Host "Operación cancelada por el usuario" -ForegroundColor Yellow
    exit 0
}

Write-Host ""

# Agregar todos los archivos
Write-Host "Agregando archivos al staging..." -ForegroundColor Yellow
git add .
if ($LASTEXITCODE -ne 0) {
    Write-Host "✗ Error al agregar archivos" -ForegroundColor Red
    exit 1
}
Write-Host "✓ Archivos agregados" -ForegroundColor Green

Write-Host ""

# Solicitar mensaje de commit
if ($args.Count -gt 2) {
    $mensajeCommit = $args[2]
    Write-Host "Mensaje de commit recibido como parámetro: $mensajeCommit" -ForegroundColor Cyan
} else {
    $mensajeCommit = Read-Host "Ingresa el mensaje del commit (o presiona Enter para usar mensaje por defecto)"
}

if ([string]::IsNullOrWhiteSpace($mensajeCommit)) {
    $mensajeCommit = "Update: Cambios en rama $nombreRama"
}

Write-Host ""

# Hacer commit
Write-Host "Creando commit..." -ForegroundColor Yellow
git commit -m $mensajeCommit
if ($LASTEXITCODE -ne 0) {
    Write-Host "⚠ Advertencia: No se pudo crear el commit (puede que no haya cambios)" -ForegroundColor Yellow
    Write-Host "  Continuando con la creación de la rama..." -ForegroundColor Yellow
}

Write-Host ""

# Crear y cambiar a la nueva rama
Write-Host "Creando rama '$nombreRama'..." -ForegroundColor Yellow
git checkout -b $nombreRama 2>$null
if ($LASTEXITCODE -ne 0) {
    # La rama puede que ya exista, intentar cambiar a ella
    Write-Host "La rama ya existe, cambiando a ella..." -ForegroundColor Yellow
    git checkout $nombreRama
    if ($LASTEXITCODE -ne 0) {
        Write-Host "✗ Error al crear/cambiar de rama" -ForegroundColor Red
        exit 1
    }
}
Write-Host "✓ Cambiado a rama '$nombreRama'" -ForegroundColor Green

Write-Host ""

# Subir a GitHub
Write-Host "Subiendo cambios a GitHub..." -ForegroundColor Yellow
Write-Host "Repositorio: https://github.com/JaredDiaz-art/Hospital_Terapia" -ForegroundColor Cyan
Write-Host "Rama: $nombreRama" -ForegroundColor Cyan
Write-Host ""

git push -u origin $nombreRama

if ($LASTEXITCODE -eq 0) {
    Write-Host ""
    Write-Host "========================================" -ForegroundColor Green
    Write-Host "  ✓ ¡Proyecto subido exitosamente!" -ForegroundColor Green
    Write-Host "========================================" -ForegroundColor Green
    Write-Host ""
    Write-Host "URL del repositorio:" -ForegroundColor Cyan
    Write-Host "https://github.com/JaredDiaz-art/Hospital_Terapia" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "URL de la rama:" -ForegroundColor Cyan
    Write-Host "https://github.com/JaredDiaz-art/Hospital_Terapia/tree/$nombreRama" -ForegroundColor Yellow
    Write-Host ""
} else {
    Write-Host ""
    Write-Host "✗ Error al subir los cambios" -ForegroundColor Red
    Write-Host ""
    Write-Host "Posibles causas:" -ForegroundColor Yellow
    Write-Host "1. No estás autenticado en GitHub" -ForegroundColor Yellow
    Write-Host "2. No tienes permisos para escribir en el repositorio" -ForegroundColor Yellow
    Write-Host "3. Problemas de conexión" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Solución:" -ForegroundColor Cyan
    Write-Host "1. Verifica tu autenticación en GitHub" -ForegroundColor White
    Write-Host "2. Usa un Personal Access Token como contraseña" -ForegroundColor White
    Write-Host "3. Verifica que tengas permisos de escritura en el repositorio" -ForegroundColor White
    Write-Host ""
    exit 1
}

Write-Host "Presiona cualquier tecla para salir..."
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")

