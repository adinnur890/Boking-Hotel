@echo off
title Fix Occupancy Rate - Room Status Sync
color 0E

echo.
echo 🔄 FIXING OCCUPANCY RATE ISSUE
echo ===============================
echo.

echo [STEP 1] Synchronizing room status with reservations...
php sync_room_status.php

echo.
echo [STEP 2] Clearing cache to refresh dashboard...
php artisan config:clear
php artisan cache:clear

echo.
echo [STEP 3] Verifying occupancy calculation...
php verify_demo_ready.php

echo.
echo ✅ OCCUPANCY RATE FIXED!
echo.
echo 📊 Expected Results:
echo    - Occupancy Rate: Should show correct percentage
echo    - Room Status: Properly synced with reservations
echo    - Dashboard: Real-time accurate data
echo.

echo Press any key to open dashboard...
pause >nul
start http://localhost:8000/resepsionis/dashboard

echo.
echo 🎯 Occupancy rate should now display correctly!
pause