@echo off
title Hotel Demo Data Generator
color 0A

echo.
echo  ██╗  ██╗ ██████╗ ████████╗███████╗██╗         ██████╗ ███████╗███╗   ███╗ ██████╗ 
echo  ██║  ██║██╔═══██╗╚══██╔══╝██╔════╝██║         ██╔══██╗██╔════╝████╗ ████║██╔═══██╗
echo  ███████║██║   ██║   ██║   █████╗  ██║         ██║  ██║█████╗  ██╔████╔██║██║   ██║
echo  ██╔══██║██║   ██║   ██║   ██╔══╝  ██║         ██║  ██║██╔══╝  ██║╚██╔╝██║██║   ██║
echo  ██║  ██║╚██████╔╝   ██║   ███████╗███████╗    ██████╔╝███████╗██║ ╚═╝ ██║╚██████╔╝
echo  ╚═╝  ╚═╝ ╚═════╝    ╚═╝   ╚══════╝╚══════╝    ╚═════╝ ╚══════╝╚═╝     ╚═╝ ╚═════╝ 
echo.
echo                           🚀 DEMO DATA GENERATOR 🚀
echo.

echo [INFO] Starting clean demo data generation...
echo.

echo [STEP 1] Clearing application cache...
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo.
echo [STEP 2] Generating room data if needed...
php generate_room_data.php

echo.
echo [STEP 3] Generating clean test data...
php generate_clean_test_data.php

echo.
echo [STEP 4] Optimizing for demo...
php artisan config:cache
php artisan route:cache

echo.
echo [SUCCESS] ✅ Demo data ready!
echo.
echo 🎯 DEMO CREDENTIALS:
echo    Owner: owner@hotel.com / owner123
echo    Admin: admin@hotel.com / admin123
echo.
echo 📊 EXPECTED METRICS:
echo    - Total Revenue: ~2.5M IDR
echo    - Today Revenue: ~900K IDR  
echo    - Occupancy Rate: 75%%
echo    - Valid Checkouts: 3 records
echo.
echo Press any key to open browser...
pause >nul

start http://localhost:8000/owner/dashboard

echo.
echo 🎉 Demo is ready! Good luck with your presentation!
pause