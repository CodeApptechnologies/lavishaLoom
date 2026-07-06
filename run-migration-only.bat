@echo off
REM Step 1: Run migrations only
cd /d c:\Users\Jetesh\lavishaloom

echo.
echo Running Razorpay database migrations...
echo.

php artisan migrate

if %ERRORLEVEL% NEQ 0 (
    echo.
    echo ERROR: Make sure PHP is installed and in your system PATH.
    echo.
    echo To add PHP to PATH:
    echo 1. Find your PHP installation folder
    echo 2. Go to System Properties ^> Environment Variables
    echo 3. Add your PHP folder to the PATH variable
    echo.
    pause
    exit /b 1
)

echo.
echo Migration completed successfully!
echo.
pause
