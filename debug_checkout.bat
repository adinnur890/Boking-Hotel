@echo off
title Debug Checkout Process
color 0C

echo.
echo 🔍 DEBUGGING CHECKOUT PROCESS
echo =============================
echo.

echo [STEP 1] Checking reservation data...
php debug_checkout.php

echo.
echo [STEP 2] Clearing Laravel cache...
php artisan config:clear
php artisan cache:clear
php artisan route:clear

echo.
echo [STEP 3] Checking Laravel logs...
echo Latest errors in storage/logs/laravel.log:
tail -n 20 storage/logs/laravel.log

echo.
echo [STEP 4] Testing checkout route...
php artisan route:list | findstr checkout

echo.
echo 🎯 DEBUGGING COMPLETE!
echo.
echo If checkout still fails:
echo 1. Check browser console for JavaScript errors
echo 2. Check Laravel logs for PHP errors
echo 3. Verify reservation status is 'paid'
echo 4. Ensure resepsionis user exists
echo.
pause