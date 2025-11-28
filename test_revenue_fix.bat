@echo off
title Test Revenue Breakdown Fix
color 0A

echo.
echo 🔧 TESTING REVENUE BREAKDOWN FIX
echo ================================
echo.

echo [STEP 1] Running debug analysis...
php debug_revenue_breakdown.php

echo.
echo [STEP 2] Testing simple fix approach...
php simple_revenue_fix.php

echo.
echo [STEP 3] Clearing cache and testing...
php artisan config:clear
php artisan cache:clear

echo.
echo [STEP 4] Final verification...
php verify_revenue_calculation.php

echo.
echo ✅ REVENUE BREAKDOWN TESTING COMPLETE!
echo.
echo 📊 Expected Results:
echo    - All 15 November transactions should be included
echo    - Month Revenue = Room Revenue + Additional Revenue
echo    - No missing transactions in breakdown
echo.
pause