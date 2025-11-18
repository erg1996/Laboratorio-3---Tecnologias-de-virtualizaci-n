@echo off
REM setup.bat

echo 🚀 Configurando Laravel con Docker...

REM Copiar archivo de entorno
copy .env.example .env

REM Construir contenedores
docker-compose up -d --build

REM Instalar dependencias de Composer
docker-compose run --rm composer install

REM Generar key de Laravel
docker-compose exec app php artisan key:generate

REM Ejecutar migraciones
docker-compose exec app php artisan migrate

echo ✅ ¡Configuración completada!
echo 🌐 Accede a: http://localhost:8000
pause