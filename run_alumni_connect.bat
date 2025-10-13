@echo off
title Alumni Connect Laravel - Launcher
color 0B

echo ========================================
echo   ALUMNI CONNECT LARAVEL LAUNCHER
echo ========================================
echo.
echo This launcher prevents auto-close issues when
echo running the script by double-clicking.
echo.

:: Check if we're in the correct directory
if not exist "alumni_connect.bat" (
    echo ERROR: alumni_connect.bat not found!
    echo Please make sure you're running this from the correct directory.
    echo.
    echo Press any key to exit...
    pause >nul
    exit /b 1
)

echo Starting Alumni Connect Manager...
echo.

:: Run the main script with error handling
call alumni_connect.bat

:: If we reach here, the script ended
echo.
echo ========================================
echo   SCRIPT EXECUTION COMPLETED
echo ========================================
echo.

:: Check if there was an error
if %errorlevel% neq 0 (
    echo The script ended with an error (Exit Code: %errorlevel%)
    echo.
    echo Possible causes:
    echo 1. User cancelled the operation
    echo 2. System error occurred
    echo 3. Missing dependencies
    echo.
    echo Press any key to restart or Ctrl+C to exit...
    pause >nul
    goto :eof
) else (
    echo The script completed successfully.
    echo.
    echo Press any key to exit...
    pause >nul
)

exit /b 0
