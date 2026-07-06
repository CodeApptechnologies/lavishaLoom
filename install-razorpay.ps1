#!/usr/bin/env pwsh
# Razorpay Installation Helper Script (PowerShell)
# This script helps install Razorpay SDK when composer is not available

Write-Host ""
Write-Host "======================================"
Write-Host "Razorpay Installation Helper" -ForegroundColor Green
Write-Host "======================================"
Write-Host ""

# Check if composer exists globally
try {
    $null = (Get-Command composer -ErrorAction Stop)
    Write-Host "[OK] Composer found globally" -ForegroundColor Green
    Write-Host "Installing Razorpay SDK..."
    composer require razorpay/razorpay
    exit 0
} catch {
    # Composer not found globally, continue
}

# Check if composer.phar exists locally
if (Test-Path "composer.phar") {
    Write-Host "[OK] composer.phar found locally" -ForegroundColor Green
    Write-Host "Installing Razorpay SDK..."
    php composer.phar require razorpay/razorpay
    exit 0
}

# Try finding PHP
try {
    $null = (Get-Command php -ErrorAction Stop)
} catch {
    Write-Host "[ERROR] PHP not found in system PATH" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please install PHP or add it to your system PATH"
    Write-Host "Download: https://www.php.net/downloads"
    exit 1
}

# Manual installation instructions
Write-Host ""
Write-Host "[INFO] Automatic composer not available" -ForegroundColor Yellow
Write-Host ""
Write-Host "Please follow these steps to manually install Razorpay:" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Edit composer.json file" -ForegroundColor White
Write-Host "   - Open: composer.json" -ForegroundColor White
Write-Host "   - Find the ""require"" section" -ForegroundColor White
Write-Host "   - Add this line:" -ForegroundColor White
Write-Host '     "razorpay/razorpay": "^2.8"' -ForegroundColor Yellow
Write-Host ""
Write-Host "2. Example composer.json ""require"" section:" -ForegroundColor White
$example = @'
    "require": {
        "php": "^8.2",
        "barryvdh/laravel-dompdf": "^3.1",
        "laravel/framework": "^12.0",
        "laravel/tinker": "^2.10.1",
        "razorpay/razorpay": "^2.8"
    }
'@
Write-Host $example -ForegroundColor Yellow
Write-Host ""
Write-Host "3. After editing composer.json, run:" -ForegroundColor White
Write-Host "   composer install" -ForegroundColor Green
Write-Host ""
Write-Host "4. If composer still not found, download from:" -ForegroundColor White
Write-Host "   https://getcomposer.org/download/" -ForegroundColor Green
Write-Host ""

Write-Host "[ALTERNATIVE] Manual Razorpay SDK Installation:" -ForegroundColor Cyan
Write-Host ""
Write-Host "If composer installation fails, you can manually copy the SDK:"
Write-Host ""
Write-Host "1. Download from: https://github.com/razorpay/razorpay-php/releases" -ForegroundColor Green
Write-Host "2. Extract the archive" -ForegroundColor Green
Write-Host "3. Copy to: vendor/razorpay/razorpay" -ForegroundColor Green
Write-Host ""

Read-Host "Press Enter to continue"
exit 1
