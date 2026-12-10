@echo off
rem Builds the full project in a folder named "pasada-app" beside this one.
set "HERE=%~dp0"
set "APP=%~dp0..\pasada-app"

if exist "%APP%" (
  echo The folder pasada-app already exists. Rename or delete it first.
  exit /b 1
)

call composer create-project "laravel/laravel:10.*" "%APP%" || goto :fail
cd /d "%APP%" || goto :fail
call composer require laravel/framework:10.50.3 filament/filament:3.3.0 livewire/livewire:3.8.11 "barryvdh/laravel-dompdf:2.*" "phpoffice/phpword:1.*" "openspout/openspout:4.*" "simplesoftwareio/simple-qrcode:4.*" -W || goto :fail
call composer require --dev "pestphp/pest:2.*" "pestphp/pest-plugin-laravel:2.*" -W || goto :fail
del /q tests\Feature\ExampleTest.php tests\Unit\ExampleTest.php 2>nul
xcopy "%HERE%overlay\*" "%APP%\" /E /Y /I /Q || goto :fail
php "%HERE%configure-env.php" "%APP%\.env" || goto :fail
php artisan filament:assets || goto :fail
php artisan optimize:clear

echo.
echo DONE. Next: create the database "pasada" in phpMyAdmin, then run inside pasada-app:
echo   php artisan migrate --seed
echo   php artisan serve
exit /b 0

:fail
echo.
echo SETUP FAILED. See the message above and the Troubleshooting part of README-STEPS.txt.
exit /b 1
