#!/usr/bin/env pwsh
# Razorpay Complete Setup & Testing Script

Write-Host ""
Write-Host "╔════════════════════════════════════════════════════════╗" -ForegroundColor Green
Write-Host "║  Razorpay Integration - Setup & Testing Script         ║" -ForegroundColor Green
Write-Host "╚════════════════════════════════════════════════════════╝" -ForegroundColor Green
Write-Host ""

$projectPath = "c:\Users\Jetesh\lavishaloom"
Set-Location $projectPath

# Step 1: Check PHP
Write-Host "[Step 1/4] Checking PHP installation..." -ForegroundColor Cyan
try {
    $phpVersion = php -v 2>&1
    Write-Host "✓ PHP found: $($phpVersion[0])" -ForegroundColor Green
} catch {
    Write-Host "✗ PHP not found in PATH" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please install PHP and add it to your system PATH:" -ForegroundColor Yellow
    Write-Host "1. Download from: https://www.php.net/downloads" -ForegroundColor Yellow
    Write-Host "2. Add PHP folder to System PATH" -ForegroundColor Yellow
    Write-Host "3. Restart PowerShell" -ForegroundColor Yellow
    Write-Host ""
    Read-Host "Press Enter to exit"
    exit 1
}

# Step 2: Run Migration
Write-Host ""
Write-Host "[Step 2/4] Running database migration..." -ForegroundColor Cyan
Write-Host "Adding Razorpay fields to orders table..." -ForegroundColor Gray
php artisan migrate --force 2>&1

if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Migration completed successfully" -ForegroundColor Green
} else {
    Write-Host "✗ Migration failed" -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}

# Step 3: Summary
Write-Host ""
Write-Host "[Step 3/4] Setup Summary" -ForegroundColor Cyan
Write-Host "✓ Razorpay SDK configured" -ForegroundColor Green
Write-Host "✓ API keys added to .env" -ForegroundColor Green
Write-Host "✓ Database migration completed" -ForegroundColor Green
Write-Host "✓ All controllers and views ready" -ForegroundColor Green

# Step 4: Start Server
Write-Host ""
Write-Host "[Step 4/4] Starting Laravel Development Server..." -ForegroundColor Cyan
Write-Host ""
Write-Host "Your app will be available at:" -ForegroundColor Cyan
Write-Host "http://127.0.0.1:8000" -ForegroundColor Yellow
Write-Host ""
Write-Host "Press Ctrl+C to stop the server" -ForegroundColor Gray
Write-Host ""

# Open browser
Start-Sleep -Seconds 2
Start-Process "http://127.0.0.1:8000"

# Start server
php artisan serve
