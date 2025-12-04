@echo off
REM Add Laragon PHP to PATH temporarily
set PATH=C:\laragon\bin\php\php-8.2.29-Win32-vs16-x64;C:\laragon\bin\nodejs\node-v18;%PATH%

cd /d C:\laragon\www\web_algo

echo.
echo ====================================
echo Laravel Development Server - WebAlgo
echo ====================================
echo.
echo Testing PHP version...
php -v
echo.
echo Starting server on http://127.0.0.1:8000
echo Press Ctrl+C to stop.
echo.

php artisan serve --host=127.0.0.1 --port=8000

pause
