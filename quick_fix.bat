@echo off
echo 🔧 HOTEL DATA QUICK FIX
echo =====================

echo.
echo 1. Validating current data...
php validate_data.php

echo.
echo 2. Running data cleanup...
php artisan fix:checkout-data

echo.
echo 3. Clearing caches...
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo.
echo 4. Final validation...
php validate_data.php

echo.
echo ✅ Quick fix completed!
pause