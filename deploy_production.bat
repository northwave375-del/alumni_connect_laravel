@echo off
title Alumni Connect Laravel - Production Deployment
color 0E

echo.
echo ========================================
echo   ALUMNI CONNECT PRODUCTION DEPLOYMENT
echo ========================================
echo.

:: Check if we're in the correct directory
if not exist "artisan" (
    echo ERROR: artisan file not found!
    echo Please make sure you're running this from the Laravel project root directory.
    pause
    exit /b 1
)

:: Warning for production deployment
echo WARNING: This will prepare the application for PRODUCTION deployment!
echo.
set /p confirm="Are you sure you want to continue? (y/n): "
if /i not "%confirm%"=="y" (
    echo Deployment cancelled.
    pause
    exit /b 0
)

:: Install/Update Composer dependencies for production
echo Installing Composer dependencies (production)...
composer install --optimize-autoloader --no-dev
echo.

:: Install/Update NPM dependencies
echo Installing NPM dependencies...
npm ci --production
echo.

:: Clear all caches
echo Clearing application caches...
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan event:clear
echo.

:: Cache configuration for production
echo Caching configuration for production...
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
echo.

:: Build production assets
echo Building production assets...
npm run build
echo.

:: Run database migrations
echo Running database migrations...
php artisan migrate --force
echo.

:: Create storage link
echo Creating storage link...
php artisan storage:link
echo.

:: Set proper permissions (Windows equivalent)
echo Setting up storage permissions...
if exist "storage" (
    attrib -r "storage\*" /s /d
    icacls "storage" /grant Everyone:(OI)(CI)F /T >nul 2>&1
)
if exist "bootstrap\cache" (
    attrib -r "bootstrap\cache\*" /s /d
    icacls "bootstrap\cache" /grant Everyone:(OI)(CI)F /T >nul 2>&1
)
echo.

:: Optimize application
echo Optimizing application...
php artisan optimize
echo.

:: Generate application key if needed
php artisan key:generate --ansi
echo.

echo ========================================
echo   PRODUCTION DEPLOYMENT COMPLETED!
echo ========================================
echo.
echo Your Laravel application is now ready for production!
echo.
echo IMPORTANT REMINDERS:
echo 1. Make sure your .env file is properly configured for production
echo 2. Set APP_ENV=production in your .env file
echo 3. Set APP_DEBUG=false in your .env file
echo 4. Configure your web server (Apache/Nginx) to point to the 'public' directory
echo 5. Set up proper SSL certificates for HTTPS
echo 6. Configure your production database settings
echo 7. Set up proper backup procedures
echo.
echo Default Admin Credentials:
echo Email: admin@alumniconnect.com
echo Password: password
echo.
echo Press any key to exit...
pause >nul
