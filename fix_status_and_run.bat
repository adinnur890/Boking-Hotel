@echo off
title Hotel Status Fix & Demo Setup
color 0A

echo 🔍 CHECKING STATUS VALUES...
php check_status_values.php

echo.
echo 🔧 RUNNING DEMO SETUP...
run_clean_demo.bat

echo.
echo ✅ Setup complete!
pause