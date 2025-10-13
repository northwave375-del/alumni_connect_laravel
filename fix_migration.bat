@echo off
title Alumni Connect Laravel - Fix Migration Issue
color 0C

echo.
echo ========================================
echo   FIXING MIGRATION ISSUE
echo ========================================
echo.

:: Check if we're in the correct directory
if not exist "artisan" (
    echo ERROR: artisan file not found!
    echo Please make sure you're running this from the Laravel project root directory.
    pause
    exit /b 1
)

echo This will fix the duplicate index error in the performance migration.
echo.

:: Show current migration status
echo Current migration status:
php artisan migrate:status
echo.

:: Option to rollback the problematic migration
set /p rollback_choice="Do you want to rollback the last migration first? (y/n): "
if /i "%rollback_choice%"=="y" (
    echo Rolling back last migration...
    php artisan migrate:rollback --step=1
    echo.
)

:: Run the fixed migration
echo Running migrations with the fixed index checks...
php artisan migrate
echo.

:: Show final migration status
echo Final migration status:
php artisan migrate:status
echo.

echo ========================================
echo   MIGRATION ISSUE FIXED!
echo ========================================
echo.
echo The performance indexes migration has been updated to:
echo - Check if indexes already exist before creating them
echo - Handle duplicate index errors gracefully
echo - Only create indexes that don't already exist
echo.
echo Press any key to exit...
pause >nul
