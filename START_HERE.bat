@echo off
title Alumni Connect Laravel - START HERE (Double-Click Safe)
color 0A

:: This script is designed to be safe for double-clicking
:: It prevents auto-close issues and provides better error handling

cls
echo.
echo ========================================
echo   ALUMNI CONNECT LARAVEL
echo   DOUBLE-CLICK SAFE LAUNCHER
echo ========================================
echo.
echo Welcome! This launcher is designed to prevent
echo the command window from closing unexpectedly.
echo.

:: Check if we're in the correct directory
if not exist "artisan" (
    echo ========================================
    echo   DIRECTORY ERROR
    echo ========================================
    echo.
    echo ERROR: Laravel artisan file not found!
    echo.
    echo Please make sure you are running this script from:
    echo c:\laragon\www\alumni_connect_laravel\
    echo.
    echo Current directory: %CD%
    echo.
    echo Press any key to exit and navigate to the correct directory...
    pause >nul
    exit /b 1
)

echo Directory check: OK
echo Current directory: %CD%
echo.

:: Check system requirements
echo Checking system requirements...
echo.

:: Check PHP
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP not found or not in PATH
    echo Please install PHP or add it to your system PATH
    echo.
    echo Press any key to exit...
    pause >nul
    exit /b 1
)
echo PHP: OK

:: Check Composer
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Composer not found or not in PATH
    echo Please install Composer or add it to your system PATH
    echo.
    echo Press any key to exit...
    pause >nul
    exit /b 1
)
echo Composer: OK

:: Check Node.js
node --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Node.js not found or not in PATH
    echo Please install Node.js or add it to your system PATH
    echo.
    echo Press any key to exit...
    pause >nul
    exit /b 1
)
echo Node.js: OK

:: Check NPM
npm --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: NPM not found or not in PATH
    echo Please install NPM or add it to your system PATH
    echo.
    echo Press any key to exit...
    pause >nul
    exit /b 1
)
echo NPM: OK

echo.
echo ========================================
echo   ALL REQUIREMENTS MET
echo ========================================
echo.
echo System is ready to run Alumni Connect Laravel!
echo.
echo Press any key to start the main application...
pause >nul

:: Clear screen and start main application
cls

:: Run main script with enhanced error handling
:run_main_script
echo.
echo ========================================
echo   STARTING ALUMNI CONNECT MANAGER
echo ========================================
echo.

:: Set error handling
set "SCRIPT_ERROR=0"

:: Run the main script
call alumni_connect.bat
set "SCRIPT_ERROR=%errorlevel%"

:: Handle script completion
if %SCRIPT_ERROR% equ 0 (
    echo.
    echo ========================================
    echo   SCRIPT COMPLETED SUCCESSFULLY
    echo ========================================
    echo.
    echo Thank you for using Alumni Connect Laravel Manager!
    echo.
) else (
    echo.
    echo ========================================
    echo   SCRIPT ENDED WITH ERROR
    echo ========================================
    echo.
    echo Exit Code: %SCRIPT_ERROR%
    echo.
    echo This could be due to:
    echo 1. User cancellation (normal)
    echo 2. System error
    echo 3. Missing dependencies
    echo 4. Permission issues
    echo.
    echo Would you like to try again?
    echo.
    set /p retry="Press Y to retry, or any other key to exit: "
    if /i "!retry!"=="y" (
        echo.
        echo Restarting...
        echo.
        goto run_main_script
    )
)

echo.
echo Press any key to close this window...
pause >nul

exit /b %SCRIPT_ERROR%
