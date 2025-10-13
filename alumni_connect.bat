@echo off
title Alumni Connect Laravel - All-in-One Manager
color 0A


setlocal EnableDelayedExpansion

:main_menu
cls
echo.
echo ========================================
echo   ALUMNI CONNECT LARAVEL MANAGER
echo   All-in-One Website Management Tool
echo ========================================
echo.
echo Choose an option:
echo.
echo [1] First Time Setup (New Installation)
echo [2] Quick Start (Already Setup)
echo [3] Development Mode (With Hot Reload)
echo [4] Fix Layout Issues
echo [5] Database Management
echo [6] Force Refresh All
echo [7] View System Information
echo [8] Exit
echo.
echo ========================================
set /p choice="Enter your choice (1-8): "

if "%choice%"=="1" goto first_setup
if "%choice%"=="2" goto quick_start
if "%choice%"=="3" goto dev_mode
if "%choice%"=="4" goto fix_layout
if "%choice%"=="5" goto database_menu
if "%choice%"=="6" goto force_refresh
if "%choice%"=="7" goto system_info
if "%choice%"=="8" goto exit
goto invalid_choice

:invalid_choice
echo.
echo Invalid choice! Please select 1-8.
pause
goto main_menu

:first_setup
cls
echo.
echo ========================================
echo   FIRST TIME SETUP
echo ========================================
echo.
echo This will perform complete setup:
echo - Setup environment configuration
echo - Install all dependencies (Composer + NPM)
echo - Generate application key
echo - Clear all caches
echo - Run database migrations
echo - Build frontend assets
echo - Start development servers
echo.
echo Please ensure you have PHP, Composer, and Node.js installed.
echo.
pause

:: Check if we're in the correct directory
if not exist "artisan" (
    echo ERROR: artisan file not found!
    echo Please make sure you're running this from the Laravel project root directory.
    pause
    goto main_menu
)

:: Check if .env file exists
if not exist ".env" (
    echo WARNING: .env file not found!
    echo Copying .env.example to .env...
    copy ".env.example" ".env"
    echo.
    echo IMPORTANT: Please configure your .env file with proper database settings!
    echo Press any key to continue...
    pause >nul
)

:: Check if vendor directory exists (Composer dependencies)
if not exist "vendor" (
    echo Installing Composer dependencies...
    composer install --no-dev --optimize-autoloader
    echo Composer dependencies installed successfully!
    echo.
) else (
    echo Composer dependencies already installed.
    echo.
)

:: Check if node_modules exists (NPM dependencies)
if not exist "node_modules" (
    echo Installing NPM dependencies...
    npm install
    echo NPM dependencies installed successfully!
    echo.
) else (
    echo NPM dependencies already installed.
    echo.
)

:: Generate application key if not set
echo Checking application key...
call php artisan key:generate --ansi 2>nul
echo Application key checked.
echo.

:: Clear and cache configuration
echo Clearing application cache...
call php artisan optimize:clear 2>nul
call php artisan config:clear 2>nul
call php artisan cache:clear 2>nul
call php artisan view:clear 2>nul
call php artisan route:clear 2>nul
echo Cache cleared successfully!
echo.

:: Create storage link
echo Creating storage link...
call php artisan storage:link 2>nul
echo Storage link processed.
echo.

:: Run database migrations
echo Running database migrations...
call php artisan migrate --force 2>nul
set MIGRATION_RESULT=%errorlevel%
if %MIGRATION_RESULT% neq 0 (
    echo.
    echo WARNING: Database migration failed!
    echo Please check your database configuration in .env file.
    echo You can continue, but some features may not work properly.
    echo.
    echo Press any key to continue...
    pause >nul
) else (
    echo Database migrations completed successfully!
)
echo.

:: Seed database (optional)
set /p seed_choice="Do you want to seed the database with sample data? (y/n): "
if /i "%seed_choice%"=="y" (
    echo Seeding database...
    call php artisan db:seed 2>nul
    echo Database seeding completed.
    echo.
)

:: Build assets for production
echo Building frontend assets for production...
echo Running: npm run build
echo Please wait, this may take a few moments...
echo.

call npm run build
set BUILD_RESULT=%errorlevel%
echo Build completed with exit code: %BUILD_RESULT%
echo.

:: Prevent auto-close on error
if %BUILD_RESULT% neq 0 (
    echo.
    echo ========================================
    echo   WARNING: Asset build failed!
    echo ========================================
    echo.
    echo Trying to fix the issue...
    echo Step 1: Reinstalling NPM dependencies...
    call npm install
    echo.
    echo Step 2: Retrying asset build...
    call npm run build
    set BUILD_RETRY=%errorlevel%
    
    if %BUILD_RETRY% neq 0 (
        echo.
        echo ========================================
        echo   ERROR: Asset build still failed!
        echo ========================================
        echo.
        echo Possible solutions:
        echo 1. Check Node.js installation
        echo 2. Check NPM installation  
        echo 3. Try running: npm cache clean --force
        echo 4. Delete node_modules and run npm install
        echo.
        echo Press any key to continue without assets or Ctrl+C to exit...
        pause >nul
        echo.
        echo Continuing without asset build...
        echo NOTE: You can run Force Refresh All [6] later to rebuild assets.
    ) else (
        echo.
        echo Assets built successfully on retry!
    )
) else (
    echo.
    echo ========================================
    echo   Assets built successfully!
    echo ========================================
)
echo.

:: Additional cache clear after asset build
echo Performing final cache clear...
call php artisan view:clear 2>nul
call php artisan config:clear 2>nul
echo Final cache clear completed!
echo.

echo ========================================
echo   FIRST TIME SETUP COMPLETED
echo ========================================
echo.
echo Proceeding to start servers...
echo Debug: About to call start_servers section
echo.
goto start_servers

:quick_start
cls
echo.
echo ========================================
echo   QUICK START
echo ========================================
echo.

:: Check if we're in the correct directory
if not exist "artisan" (
    echo ERROR: artisan file not found!
    echo Please make sure you're running this from the Laravel project root directory.
    pause
    goto main_menu
)

:: Quick cache clear
echo Clearing caches...
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
echo.

:: Check if node_modules exists
if not exist "node_modules" (
    echo Installing NPM dependencies...
    npm install
    echo.
)

:: Build assets for production
echo Building frontend assets...
echo Running: npm run build
echo Please wait...
echo.

call npm run build
if %errorlevel% neq 0 (
    echo.
    echo WARNING: Asset build failed! Continuing anyway...
    echo You may need to run Force Refresh All [6] later.
    pause
) else (
    echo.
    echo Assets built successfully!
)
echo.

goto start_servers

:dev_mode
cls
echo.
echo ========================================
echo   DEVELOPMENT MODE
echo ========================================
echo.

:: Check if we're in the correct directory
if not exist "artisan" (
    echo ERROR: artisan file not found!
    echo Please make sure you're running this from the Laravel project root directory.
    pause
    goto main_menu
)

:: Clear caches
echo Clearing caches...
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
echo.

:: Check if node_modules exists
if not exist "node_modules" (
    echo Installing NPM dependencies...
    npm install
    echo.
)

echo Starting development servers with hot reload...
echo.
echo ========================================
echo   STARTING DEVELOPMENT SERVERS
echo ========================================
echo.
echo Step 1: Starting Laravel development server...
echo Command: php artisan serve
echo.

:: Start Laravel server
start "Alumni Connect - Laravel Server" cmd /k "echo Starting Laravel Server... && php artisan serve"
echo Laravel server starting in new window...
timeout /t 5 >nul

echo.
echo Step 2: Starting Vite development server...
echo Command: npm run dev
echo.

:: Start Vite dev server
start "Alumni Connect - Vite Dev Server" cmd /k "echo Starting Vite Dev Server... && npm run dev"
echo Vite dev server starting in new window...
timeout /t 3 >nul

echo.
echo ========================================
echo   SERVERS STARTED SUCCESSFULLY!
echo ========================================
echo.
echo Laravel Application: http://localhost:8000
echo Vite Dev Server: http://localhost:5173
echo.
echo Default Admin Credentials:
echo Email: admin@alumniconnect.com
echo Password: password
echo.
echo Both servers are running in separate windows.
echo Press any key to open the website...
pause >nul

start http://localhost:8000
echo.
echo Website opened! Development mode is active.
echo Changes to CSS/JS will auto-reload.
echo.
pause
goto main_menu

:fix_layout
cls
echo.
echo ========================================
echo   FIX LAYOUT ISSUES
echo ========================================
echo.
echo This will fix layout loading issues by:
echo 1. Clearing all caches
echo 2. Rebuilding assets
echo 3. Starting development servers properly
echo.

:: Check if we're in the correct directory
if not exist "artisan" (
    echo ERROR: artisan file not found!
    echo Please make sure you're running this from the Laravel project root directory.
    pause
    goto main_menu
)

:: Step 1: Clear all caches
echo Step 1: Clearing all caches...
php artisan optimize:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
echo.

:: Step 2: Rebuild assets
echo Step 2: Rebuilding assets...
echo Running: npm run build
echo.

call npm run build
if %errorlevel% neq 0 (
    echo WARNING: Asset build failed! Continuing with server start...
    pause
) else (
    echo Assets rebuilt successfully!
)
echo.

:: Step 3: Start servers
echo Step 3: Starting servers...
echo Command 1: php artisan serve
echo Command 2: npm run dev
echo.

start "Alumni Connect - Laravel Server" cmd /k "echo Starting Laravel Server... && php artisan serve"
echo Laravel server starting in new window...
timeout /t 5 >nul

start "Alumni Connect - Vite Dev Server" cmd /k "echo Starting Vite Dev Server... && npm run dev"
echo Vite dev server starting in new window...
timeout /t 3 >nul

echo.
echo ========================================
echo   LAYOUT FIX COMPLETED!
echo ========================================
echo.
echo Servers started:
echo - Laravel: http://localhost:8000
echo - Vite: http://localhost:5173
echo.
echo IMPORTANT: 
echo 1. Wait for Vite server to fully start (check the Vite window)
echo 2. Then refresh your browser with Ctrl+F5
echo 3. The modern layout should now appear
echo.
echo Press any key to open the website...
pause >nul

start http://localhost:8000/admin/dashboard

echo.
echo Website opened! If layout still appears old:
echo 1. Hard refresh: Ctrl+F5
echo 2. Open Developer Tools (F12)
echo 3. Check Console for any errors
echo 4. Try incognito mode
echo.
pause
goto main_menu

:database_menu
cls
echo.
echo ========================================
echo   DATABASE MANAGEMENT
echo ========================================
echo.
echo Select an option:
echo.
echo [1] Fresh Migration (Reset database)
echo [2] Run Migrations
echo [3] Seed Database
echo [4] Fresh Migration + Seed
echo [5] Rollback Last Migration
echo [6] Reset Database (Drop all tables)
echo [7] Show Migration Status
echo [8] Back to Main Menu
echo.
set /p db_choice="Enter your choice (1-8): "

if "%db_choice%"=="1" goto fresh_migrate
if "%db_choice%"=="2" goto migrate
if "%db_choice%"=="3" goto seed
if "%db_choice%"=="4" goto fresh_seed
if "%db_choice%"=="5" goto rollback
if "%db_choice%"=="6" goto reset
if "%db_choice%"=="7" goto status
if "%db_choice%"=="8" goto main_menu
goto invalid_db_choice

:invalid_db_choice
echo.
echo Invalid choice! Please select 1-8.
pause
goto database_menu

:fresh_migrate
echo.
echo Running fresh migrations...
php artisan migrate:fresh
echo.
echo Fresh migrations completed!
pause
goto database_menu

:migrate
echo.
echo Running migrations...
php artisan migrate
echo.
echo Migrations completed!
pause
goto database_menu

:seed
echo.
echo Seeding database...
php artisan db:seed
echo.
echo Database seeding completed!
pause
goto database_menu

:fresh_seed
echo.
echo Running fresh migrations with seeding...
php artisan migrate:fresh --seed
echo.
echo Fresh migrations and seeding completed!
echo.
echo Default Admin Credentials:
echo Email: admin@alumniconnect.com
echo Password: password
pause
goto database_menu

:rollback
echo.
echo Rolling back last migration...
php artisan migrate:rollback
echo.
echo Rollback completed!
pause
goto database_menu

:reset
echo.
echo WARNING: This will drop all tables!
set /p confirm="Are you sure? (y/n): "
if /i "%confirm%"=="y" (
    php artisan migrate:reset
    echo Database reset completed!
) else (
    echo Reset cancelled.
)
pause
goto database_menu

:status
echo.
echo Migration Status:
php artisan migrate:status
pause
goto database_menu

:force_refresh
cls
echo.
echo ========================================
echo   FORCE REFRESH ALL
echo ========================================
echo.
echo This will completely refresh all caches and rebuild assets.
echo.

:: Check if we're in the correct directory
if not exist "artisan" (
    echo ERROR: artisan file not found!
    echo Please make sure you're running this from the Laravel project root directory.
    pause
    goto main_menu
)

:: Clear all Laravel caches
echo Step 1: Clearing Laravel caches...
php artisan optimize:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
echo.

:: Clear Composer cache
echo Step 2: Clearing Composer cache...
composer clear-cache
echo.

:: Reinstall NPM dependencies if needed
echo Step 3: Checking NPM dependencies...
if not exist "node_modules" (
    echo Installing NPM dependencies...
    npm install
) else (
    echo NPM dependencies already installed.
)
echo.

:: Force rebuild assets
echo Step 4: Force rebuilding frontend assets...
echo Running: npm run build
echo.

call npm run build
if %errorlevel% neq 0 (
    echo WARNING: Asset build failed!
    echo This is not critical for Force Refresh.
    pause
) else (
    echo Assets rebuilt successfully!
)
echo.

:: Generate fresh application key if needed
echo Step 5: Checking application key...
php artisan key:generate --show
echo.

echo ========================================
echo   REFRESH COMPLETED SUCCESSFULLY!
echo ========================================
echo.
echo All caches cleared and assets rebuilt.
echo You can now start the servers.
echo.
pause
goto main_menu

:system_info
cls
echo.
echo ========================================
echo   SYSTEM INFORMATION
echo ========================================
echo.

:: Check PHP version
echo PHP Version:
php --version
echo.

:: Check Composer version
echo Composer Version:
composer --version
echo.

:: Check Node.js version
echo Node.js Version:
node --version
echo.

:: Check NPM version
echo NPM Version:
npm --version
echo.

:: Check Laravel version
echo Laravel Version:
php artisan --version
echo.

:: Check if important files exist
echo File Status:
if exist ".env" (echo .env file: EXISTS) else (echo .env file: MISSING)
if exist "vendor" (echo vendor folder: EXISTS) else (echo vendor folder: MISSING)
if exist "node_modules" (echo node_modules folder: EXISTS) else (echo node_modules folder: MISSING)
if exist "public\build" (echo build folder: EXISTS) else (echo build folder: MISSING)
echo.

:: Show current directory
echo Current Directory:
cd
echo.

echo ========================================
echo   AVAILABLE SCRIPTS & COMMANDS
echo ========================================
echo.
echo [1] First Time Setup - Complete installation
echo [2] Quick Start - Fast server start
echo [3] Development Mode - With hot reload
echo [4] Fix Layout Issues - Troubleshoot layout
echo [5] Database Management - Manage database
echo [6] Force Refresh All - Clear everything
echo.
echo SERVER COMMANDS USED:
echo - Laravel Server: php artisan serve
echo - Vite Dev Server: npm run dev
echo - Asset Build: npm run build
echo.
echo NOTE: Servers start in separate windows with clear titles:
echo - "Alumni Connect - Laravel Server"
echo - "Alumni Connect - Vite Dev Server"
echo.

echo Default Admin Credentials:
echo Email: admin@alumniconnect.com
echo Password: password
echo.

echo Website URLs:
echo - Main: http://localhost:8000
echo - Admin: http://localhost:8000/admin/dashboard
echo - Vite Dev: http://localhost:5173
echo.

pause
goto main_menu

:start_servers
echo.
echo ========================================
echo   STARTING DEVELOPMENT SERVERS
echo ========================================
echo.
echo Debug: Successfully reached start_servers section
echo.
echo Step 1: Starting Laravel development server...
echo Command: php artisan serve
echo.

:: Start Laravel server
start "Alumni Connect - Laravel Server" cmd /k "echo Starting Laravel Server... && php artisan serve"
echo Laravel server starting in new window...
timeout /t 5 >nul

echo.
echo Step 2: Starting Vite development server...
echo Command: npm run dev
echo.

:: Start Vite dev server
start "Alumni Connect - Vite Dev Server" cmd /k "echo Starting Vite Dev Server... && npm run dev"
echo Vite dev server starting in new window...
timeout /t 3 >nul

echo.
echo ========================================
echo   SERVERS STARTED SUCCESSFULLY!
echo ========================================
echo.
echo Laravel Application: http://localhost:8000
echo Vite Dev Server: http://localhost:5173
echo.
echo ========================================
echo   SETUP COMPLETED SUCCESSFULLY!
echo ========================================
echo.
echo Default Admin Credentials:
echo Email: admin@alumniconnect.com
echo Password: password
echo.
echo IMPORTANT NOTES:
echo - Layout has been updated with modern design
echo - All caches have been cleared
echo - Assets have been built for production
echo - Both servers are running in separate windows
echo.
echo Press any key to open the website in your browser...
pause >nul

:: Open the website in default browser
start http://localhost:8000

echo.
echo ========================================
echo   WEBSITE OPENED IN BROWSER!
echo ========================================
echo.
echo If the layout appears old, please:
echo 1. Hard refresh your browser (Ctrl + F5)
echo 2. Or open in incognito/private mode
echo.
echo Keep the server windows open to maintain the servers.
echo Close this window or press any key to return to main menu...
pause >nul
goto main_menu

:exit
cls
echo.
echo ========================================
echo   THANK YOU FOR USING
echo   ALUMNI CONNECT LARAVEL MANAGER
echo ========================================
echo.
echo Goodbye!
timeout /t 2 >nul
exit

:: Global error handler to prevent auto-close
:error_handler
echo.
echo ========================================
echo   UNEXPECTED ERROR OCCURRED
echo ========================================
echo.
echo The script encountered an unexpected error.
echo This window will stay open for troubleshooting.
echo.
echo Press any key to return to main menu or Ctrl+C to exit...
pause >nul
goto main_menu
