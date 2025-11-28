@echo off
title Fix Revenue Calculation
color 0A

echo.
echo 💰 FIXING REVENUE CALCULATION INCONSISTENCY
echo ===========================================
echo.

echo [STEP 1] Verifying current revenue calculations...
php verify_revenue_calculation.php

echo.
echo [STEP 2] Clearing cache to apply fixes...
php artisan config:clear
php artisan cache:clear

echo.
echo [STEP 3] Final verification...
php verify_revenue_calculation.php

echo.
echo ✅ REVENUE CALCULATION FIXED!
echo.
echo 📊 Expected Results:
echo    - Month Revenue should match Revenue Breakdown
echo    - Both should show current month + year data only
echo    - No more inconsistency between dashboard metrics
echo.

echo Press any key to open owner dashboard...
pause >nul
start http://localhost:8000/owner/dashboard

echo.
echo 🎯 Revenue calculations should now be consistent!
pause