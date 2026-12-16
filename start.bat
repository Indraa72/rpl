@echo off
title Laju Rental
echo Server berjalan di http://localhost:8000  (tekan Ctrl+C untuk berhenti)
start "" http://localhost:8000
php artisan serve
