@echo off
title FINAL HOTEL DEMO SETUP
color 0A

echo.
echo ████████████████████████████████████████████████████████████████
echo █                    FINAL DEMO SETUP                         █
echo █                  100%% READY FOR UJIKOM                     █
echo ████████████████████████████████████████████████████████████████
echo.

echo [STEP 1] Testing column mappings...
php final_column_test.php

echo.
echo [STEP 2] Clearing cache...
php artisan config:clear
php artisan cache:clear

echo.
echo [STEP 3] Generating room data...
php generate_room_data.php

echo.
echo [STEP 4] Generating test data...
php generate_safe_test_data.php

echo.
echo [STEP 5] Final verification...
php verify_demo_ready.php

echo.
echo [STEP 6] Optimizing system...
php artisan config:cache
php artisan route:cache

echo.
echo ████████████████████████████████████████████████████████████████
echo █                     DEMO READY! 🎉                         █
echo █                                                              █
echo █  Owner Login: owner@hotel.com / owner123                    █
echo █  Dashboard: http://localhost:8000/owner/dashboard           █
echo █                                                              █
echo █  Expected Metrics:                                          █
echo █  - Total Revenue: ~2.5M IDR                                 █
echo █  - Today Revenue: ~900K IDR                                 █
echo █  - Occupancy Rate: 75%%                                      █
echo █  - Valid Checkouts: 3 records                               █
echo ████████████████████████████████████████████████████████████████
echo.

echo Press any key to open dashboard...
pause >nul
start http://localhost:8000/owner/dashboard

echo.
echo 🎯 GOOD LUCK WITH YOUR UJIKOM PRESENTATION! 🏆
pause