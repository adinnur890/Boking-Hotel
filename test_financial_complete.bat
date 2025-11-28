@echo off
title Test Financial Report Complete Fix
color 0A

echo.
echo 📊 TESTING COMPLETE FINANCIAL REPORT FIX
echo ========================================
echo.

echo [STEP 1] Testing financial report data...
php test_financial_data.php

echo.
echo [STEP 2] Analyzing date range issues...
php fix_financial_date_range.php

echo.
echo [STEP 3] Clearing cache...
php artisan config:clear
php artisan cache:clear

echo.
echo ✅ FINANCIAL REPORT TESTING COMPLETE!
echo.
echo 📋 Check the results above:
echo    - If data exists but date range is wrong, update default dates
echo    - If relationships are broken, check tipe_kamar_id values
echo    - If no data exists, run demo data generation first
echo.
pause