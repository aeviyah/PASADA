@echo off
rem Runs after setup.bat. Writes everything into pasada-report.txt. Does not erase your data.
set "REPORT=%~dp0pasada-report.txt"
cd /d "%~dp0..\pasada-app" || (echo Run setup.bat first. & exit /b 1)

rem Clearing cached config keeps the tests on their in-memory database, not on MySQL.
call php artisan config:clear >nul 2>&1

echo ===== PHP =====> "%REPORT%"
call php -v >> "%REPORT%" 2>&1
echo ===== PACKAGES =====>> "%REPORT%"
call composer show --direct >> "%REPORT%" 2>&1
echo ===== ROUTES =====>> "%REPORT%"
call php artisan route:list >> "%REPORT%" 2>&1
echo ===== MIGRATIONS =====>> "%REPORT%"
call php artisan migrate:status >> "%REPORT%" 2>&1
echo ===== TESTS =====>> "%REPORT%"
call php artisan test >> "%REPORT%" 2>&1

echo Done. Send this file back: %REPORT%
