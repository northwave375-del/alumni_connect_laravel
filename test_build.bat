@echo off
title Test NPM Build - Alumni Connect
color 0E

echo ========================================
echo   TEST NPM BUILD SCRIPT
echo ========================================
echo.
echo This script will test npm build in isolation
echo to identify the force close issue.
echo.

:: Check if we're in the correct directory
if not exist "artisan" (
    echo ERROR: artisan file not found!
    echo Please make sure you're running this from the Laravel project root directory.
    pause
    exit /b 1
)

echo Step 1: Checking Node.js and NPM...
node --version
npm --version
echo.

echo Step 2: Checking package.json...
if exist "package.json" (
    echo package.json exists
) else (
    echo ERROR: package.json not found!
    pause
    exit /b 1
)
echo.

echo Step 3: Checking node_modules...
if exist "node_modules" (
    echo node_modules exists
) else (
    echo Installing NPM dependencies...
    call npm install
    if %errorlevel% neq 0 (
        echo ERROR: npm install failed!
        pause
        exit /b 1
    )
)
echo.

echo Step 4: Running npm run build...
echo Command: npm run build
echo Starting build process...
echo.

call npm run build
set BUILD_RESULT=%errorlevel%

echo.
echo ========================================
echo   BUILD PROCESS COMPLETED
echo ========================================
echo.
echo Exit code: %BUILD_RESULT%

if %BUILD_RESULT% equ 0 (
    echo Status: SUCCESS
    echo Build completed successfully!
) else (
    echo Status: FAILED
    echo Build failed with error code %BUILD_RESULT%
)

echo.
echo ========================================
echo   TEST COMPLETED
echo ========================================
echo.
echo If you see this message, the script did NOT force close.
echo This means the issue is elsewhere in the main script.
echo.
echo Press any key to exit...
pause >nul

echo.
echo Script ending normally...
timeout /t 2 >nul
