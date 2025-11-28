@echo off
title Fix Financial Report Error
color 0C

echo.
echo 🔧 FIXING FINANCIAL REPORT ERROR
echo ================================
echo.

echo [STEP 1] Checking tipe_kamars table structure...
php check_tipe_kamars_columns.php

echo.
echo [STEP 2] Testing and fixing financial report query...
php fix_financial_report.php

echo.
echo [STEP 3] Clearing cache to apply fixes...
php artisan config:clear
php artisan cache:clear

echo.
echo ✅ FINANCIAL REPORT FIX COMPLETE!
echo.
echo 📊 The financial report should now work without column errors.
echo If issues persist, check the recommended column name from Step 2.
echo.
pause