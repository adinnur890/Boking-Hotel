@echo off
title Fix Financial Report JOINs
color 0A

echo.
echo 🔧 FIXING FINANCIAL REPORT JOIN COLUMNS
echo =======================================
echo.

echo [STEP 1] Checking kamars table structure...
php check_kamars_columns.php

echo.
echo [STEP 2] Testing different JOIN columns...
php test_financial_query.php

echo.
echo [STEP 3] Clearing cache...
php artisan config:clear
php artisan cache:clear

echo.
echo ✅ FINANCIAL REPORT JOIN FIX COMPLETE!
echo.
echo 📊 Check the test results above to see which JOIN column works.
echo If a correct column was found, update DashboardController.php accordingly.
echo.
pause