@echo off
title RC JEWELLERY SERVER (KEEP THIS WINDOW OPEN)
color 06
cls
echo ======================================================================
echo           RC JEWELLERY - LUXURY GOLD E-COMMERCE SERVER
echo ======================================================================
echo.
echo   * Customer Website:      http://localhost:8000
echo   * Admin Dashboard:       http://localhost:8000/admin/dashboard
echo   * Daily Gram Rates:      http://localhost:8000/admin/metal-rates
echo   * Categories & Charges:  http://localhost:8000/admin/categories
echo   * Live Gold Calculator:  http://localhost:8000/calculator
echo.
echo   * Admin Credentials:
echo     Email:    admin@rcjewellery.com
echo     Password: password
echo.
echo   [!] KEEP THIS WINDOW OPEN while using the website!
echo ======================================================================
echo.

cd /d "%~dp0"
php artisan config:clear
php artisan serve --host=0.0.0.0 --port=8000

echo.
echo Server stopped.
pause
