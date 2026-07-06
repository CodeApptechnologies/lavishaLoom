@echo off
REM Complete Razorpay Setup and Testing Script
REM This script will:
REM 1. Run database migrations
REM 2. Start the Laravel dev server  
REM 3. Open your browser for testing

echo.
echo ========================================
echo Razorpay Integration - Setup & Test
echo ========================================
echo.

REM Change to project directory
cd /d c:\Users\Jetesh\lavishaloom

echo [1/3] Running database migrations...
php artisan migrate
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Migration failed. Make sure PHP is in your PATH.
    pause
    exit /b 1
)

echo.
echo [2/3] Starting Laravel development server...
echo Your app will be available at: http://127.0.0.1:8000
echo.

REM Start Laravel server in a new window
start cmd /k "cd /d c:\Users\Jetesh\lavishaloom && php artisan serve"

echo.
echo [3/3] Opening browser for testing...
timeout /t 3
start http://127.0.0.1:8000

echo.
echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo Next Steps:
echo 1. Add a product to cart
echo 2. Go to checkout
echo 3. Test COD payment
echo 4. Test Razorpay payment with test card:
echo    Card: 4111111111111111
echo    Expiry: 12/25
echo    CVV: 123
echo.
echo Press any key to exit...
pause

