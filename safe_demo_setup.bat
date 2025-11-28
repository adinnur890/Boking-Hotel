@echo off
title SAFE DEMO SETUP - Foreign Key Aware
color 0A

echo.
echo 🛡️  SAFE EMERGENCY DEMO SETUP
echo =============================
echo.
echo This script respects foreign key constraints
echo and uses database transactions for safety.
echo.

echo [STEP 1] Checking foreign key constraints...
php check_foreign_keys.php

echo.
echo [STEP 2] Running safe cleanup with transaction...
php safe_emergency_cleanup.php

echo.
echo [STEP 3] Clearing application cache...
php artisan config:clear
php artisan cache:clear

echo.
echo [STEP 4] Final verification...
php verify_data_integrity.php

echo.
echo ✅ SAFE DEMO SETUP COMPLETE!
echo.
echo 📊 Expected Results:
echo    - Clean data with proper relationships
echo    - No foreign key constraint violations
echo    - Transaction-safe operations
echo    - Ready for UJIKOM presentation
echo.

echo Press any key to open dashboard...
pause >nul
start http://localhost:8000/owner/dashboard

echo.
echo 🎯 System is now safely configured for demo!
pause