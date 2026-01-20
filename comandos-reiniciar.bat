@echo off
echo ====================================
echo Reiniciando aplicación Laravel
echo ====================================
echo.

echo [1/4] Ejecutando migraciones...
php artisan migrate
echo.

echo [2/4] Limpiando caches...
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
echo.

echo [3/4] Compilando assets con Vite...
call npm run build
echo.

echo [4/4] Iniciando servidor...
echo.
echo ====================================
echo Servidor iniciado!
echo Abre tu navegador en: http://localhost:8000
echo Para detener el servidor presiona Ctrl+C
echo ====================================
echo.

php artisan serve



