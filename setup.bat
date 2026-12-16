@echo off
title Setup Laju Rental
echo ==========================================
echo   Setup Laju Rental (Sistem Rental Kendaraan)
echo ==========================================
echo.
echo Pastikan Apache dan MySQL di XAMPP sudah di-Start.
echo.

if not exist .env copy .env.example .env >nul

echo [1/4] Memasang dependensi (composer install)...
call composer install --no-interaction
if errorlevel 1 goto gagal

echo [2/4] Membuat APP_KEY...
php artisan key:generate --force
if errorlevel 1 goto gagal

echo [3/4] Membuat database...
php database\buat_database.php
if errorlevel 1 goto gagal

echo [4/4] Membuat tabel dan mengisi data contoh...
php artisan migrate:fresh --seed --force
if errorlevel 1 goto gagal

echo.
echo ==========================================
echo   SELESAI
echo   Jalankan start.bat, atau buka lewat Apache:
echo   http://localhost/rental-kendaraan/public
echo   (bila folder ini ada di C:\xampp\htdocs\rental-kendaraan)
echo ==========================================
pause
exit /b 0

:gagal
echo.
echo Setup berhenti karena ada kesalahan. Baca pesan di atas.
pause
exit /b 1
