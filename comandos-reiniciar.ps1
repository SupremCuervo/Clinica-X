Write-Host "====================================" -ForegroundColor Cyan
Write-Host "Reiniciando aplicación Laravel" -ForegroundColor Cyan
Write-Host "====================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "[1/4] Ejecutando migraciones..." -ForegroundColor Yellow
php artisan migrate
Write-Host ""

Write-Host "[2/4] Limpiando caches..." -ForegroundColor Yellow
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
Write-Host ""

Write-Host "[3/4] Compilando assets con Vite..." -ForegroundColor Yellow
npm run build
Write-Host ""

Write-Host "[4/4] Iniciando servidor..." -ForegroundColor Yellow
Write-Host ""
Write-Host "====================================" -ForegroundColor Green
Write-Host "Servidor iniciado!" -ForegroundColor Green
Write-Host "Abre tu navegador en: http://localhost:8000" -ForegroundColor Green
Write-Host "Para detener el servidor presiona Ctrl+C" -ForegroundColor Green
Write-Host "====================================" -ForegroundColor Green
Write-Host ""

php artisan serve



