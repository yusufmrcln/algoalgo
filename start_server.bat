@echo off
setlocal enabledelayedexpansion
cd /d C:\laragon\www\web_algo
title Laravel Development Server - WebAlgo
echo.
echo ====================================
echo Laravel Development Server - WebAlgo
echo ====================================
echo Starting on: http://127.0.0.1:8000
echo Press Ctrl+C to stop the server
echo.
set PHP_PATH=C:\laragon\bin\php\php-8.2.29-Win32-vs16-x64
echo PHP: !PHP_PATH!
echo.
!PHP_PATH!\php.exe artisan serve --host=127.0.0.1 --port=8000
pause
