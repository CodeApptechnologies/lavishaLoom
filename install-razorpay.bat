@echo off
REM Razorpay Installation Helper Script
REM This script helps install Razorpay SDK when composer is not available

echo.
echo ======================================
echo Razorpay Installation Helper
echo ======================================
echo.

REM Check if composer exists globally
where composer >nul 2>nul
if %ERRORLEVEL% EQU 0 (
    echo [OK] Composer found globally
    echo Installing Razorpay SDK...
    composer require razorpay/razorpay
    goto done
)

REM Check if composer.phar exists locally
if exist composer.phar (
    echo [OK] composer.phar found locally
    echo Installing Razorpay SDK...
    php composer.phar require razorpay/razorpay
    goto done
)

REM Try finding PHP
where php >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] PHP not found in system PATH
    echo.
    echo Please install PHP or add it to your system PATH
    echo Download: https://www.php.net/downloads
    goto fail
)

REM Manual installation instructions
echo.
echo [INFO] Automatic composer not available
echo.
echo Please follow these steps to manually install Razorpay:
echo.
echo 1. Edit composer.json file
echo    - Open: composer.json
echo    - Find the "require" section
echo    - Add this line:
echo      "razorpay/razorpay": "^2.8"
echo.
echo 2. Example composer.json "require" section:
echo    "require": {
echo        "php": "^8.2",
echo        "barryvdh/laravel-dompdf": "^3.1",
echo        "laravel/framework": "^12.0",
echo        "laravel/tinker": "^2.10.1",
echo        "razorpay/razorpay": "^2.8"
echo    }
echo.
echo 3. After editing composer.json, run:
echo    composer install
echo.
echo 4. If composer still not found, download from:
echo    https://getcomposer.org/download/
echo.
goto fail

:done
echo.
echo [SUCCESS] Installation complete!
echo.
echo Next steps:
echo 1. Add to .env:
echo    RAZORPAY_KEY_ID=your_key_id
echo    RAZORPAY_KEY_SECRET=your_key_secret
echo.
echo 2. Run migration:
echo    php artisan migrate
echo.
echo 3. Test the payment flow in checkout
echo.
pause
exit /b 0

:fail
echo.
echo [FAILED] Could not complete installation
echo.
echo For help, see: RAZORPAY_SETUP.md
echo.
pause
exit /b 1
