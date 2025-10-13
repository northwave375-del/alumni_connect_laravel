@echo off
title Test First Setup - Alumni Connect
color 0C

echo ========================================
echo   TEST FIRST SETUP FLOW
echo ========================================
echo.

:: Check if we're in the correct directory
if not exist "artisan" (
    echo ERROR: artisan file not found!
    pause
    exit /b 1
)

echo Step 1: Database seeding prompt...
set /p seed_choice="Do you want to seed the database with sample data? (y/n): "
if /i "%seed_choice%"=="y" (
    echo Seeding database...
    call php artisan db:seed 2>nul
    echo Database seeding completed.
    echo.
)

echo Step 2: Building assets...
echo Running: npm run build
echo Please wait...
echo.

call npm run build
set BUILD_RESULT=%errorlevel%
echo Build completed with exit code: %BUILD_RESULT%
echo.

if %BUILD_RESULT% neq 0 (
    echo WARNING: Asset build failed!
    pause
) else (
    echo Assets built successfully!
)

echo Step 3: Final cache clear...
call php artisan view:clear 2>nul
call php artisan config:clear 2>nul
echo Final cache clear completed!
echo.

echo Step 4: About to proceed to server start...
echo Debug: This is where the main script might be failing
echo.

echo ========================================
echo   TEST FLOW COMPLETED SUCCESSFULLY
echo ========================================
echo.
echo If you see this message, the basic flow works.
echo The issue might be in the server start section.
echo.
echo Press any key to exit...
pause >nul

echo Script completed normally.
timeout /t 2 >nul
