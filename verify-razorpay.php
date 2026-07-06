#!/usr/bin/env php
<?php
/**
 * Razorpay Integration Verification Script
 * 
 * This script verifies that all Razorpay integration components are properly installed.
 * Run: php verify-razorpay.php
 */

require_once __DIR__ . '/bootstrap/app.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "\n";
echo "╔════════════════════════════════════════════════════════╗\n";
echo "║  Razorpay Integration Verification Script              ║\n";
echo "╚════════════════════════════════════════════════════════╝\n";
echo "\n";

$passed = 0;
$failed = 0;

// Check 1: Razorpay SDK installed
echo "1. Checking Razorpay SDK Installation... ";
if (class_exists('Razorpay\Api\Api')) {
    echo "✓ PASS\n";
    $passed++;
} else {
    echo "✗ FAIL\n";
    echo "   Run: composer require razorpay/razorpay\n";
    $failed++;
}

// Check 2: Configuration file
echo "2. Checking Razorpay Configuration... ";
if (file_exists(__DIR__ . '/config/razorpay.php')) {
    echo "✓ PASS\n";
    $passed++;
} else {
    echo "✗ FAIL\n";
    echo "   Missing: config/razorpay.php\n";
    $failed++;
}

// Check 3: Environment variables
echo "3. Checking Environment Variables... ";
$keyId = env('RAZORPAY_KEY_ID', env('RAZORPAY_KEY'));
$keySecret = env('RAZORPAY_KEY_SECRET', env('RAZORPAY_SECRET'));

if (!empty($keyId) && !empty($keySecret)) {
    echo "✓ PASS\n";
    echo "   Key ID: " . substr($keyId, 0, 10) . "...\n";
    echo "   Key Secret: " . substr($keySecret, 0, 10) . "...\n";
    $passed++;
} else {
    echo "✗ FAIL\n";
    echo "   Please set RAZORPAY_KEY_ID and RAZORPAY_KEY_SECRET in .env\n";
    $failed++;
}

// Check 4: Payment Controller
echo "4. Checking Payment Controller... ";
if (file_exists(__DIR__ . '/app/Http/Controllers/Frontend/PaymentController.php')) {
    if (class_exists('App\Http\Controllers\Frontend\PaymentController')) {
        echo "✓ PASS\n";
        $passed++;
    } else {
        echo "✗ FAIL\n";
        echo "   Run: composer dump-autoload\n";
        $failed++;
    }
} else {
    echo "✗ FAIL\n";
    echo "   Missing: app/Http/Controllers/Frontend/PaymentController.php\n";
    $failed++;
}

// Check 5: Database migration
echo "5. Checking Database Migration... ";
try {
    $schema = \Illuminate\Support\Facades\Schema::class;
    if (method_exists($schema, 'hasColumn') && $schema::hasTable('orders')) {
        $hasRazorpayId = $schema::hasColumn('orders', 'razorpay_payment_id');
        $hasRazorpayOrderId = $schema::hasColumn('orders', 'razorpay_order_id');
        $hasSignature = $schema::hasColumn('orders', 'razorpay_signature');
        
        if ($hasRazorpayId && $hasRazorpayOrderId && $hasSignature) {
            echo "✓ PASS\n";
            echo "   All Razorpay columns present\n";
            $passed++;
        } else {
            echo "✗ FAIL\n";
            echo "   Missing Razorpay columns. Run: php artisan migrate\n";
            $failed++;
        }
    } else {
        echo "✗ FAIL\n";
        echo "   Orders table not found\n";
        $failed++;
    }
} catch (Exception $e) {
    echo "✗ FAIL\n";
    echo "   Error: " . $e->getMessage() . "\n";
    $failed++;
}

// Check 6: Routes
echo "6. Checking Routes... ";
$routesFile = __DIR__ . '/routes/web.php';
if (file_exists($routesFile)) {
    $content = file_get_contents($routesFile);
    if (strpos($content, 'payment.createOrder') !== false && 
        strpos($content, 'PaymentController') !== false) {
        echo "✓ PASS\n";
        echo "   Payment routes registered\n";
        $passed++;
    } else {
        echo "✗ FAIL\n";
        echo "   Payment routes not found in routes/web.php\n";
        $failed++;
    }
} else {
    echo "✗ FAIL\n";
    echo "   routes/web.php not found\n";
    $failed++;
}

// Check 7: Payment view
echo "7. Checking Payment View... ";
$paymentView = __DIR__ . '/resources/views/frontend/checkout/payment.blade.php';
if (file_exists($paymentView)) {
    $content = file_get_contents($paymentView);
    if (strpos($content, 'razorpay') !== false || strpos($content, 'Razorpay') !== false) {
        echo "✓ PASS\n";
        $passed++;
    } else {
        echo "✗ FAIL\n";
        echo "   Payment view doesn't contain Razorpay code\n";
        $failed++;
    }
} else {
    echo "✗ FAIL\n";
    echo "   Missing: resources/views/frontend/checkout/payment.blade.php\n";
    $failed++;
}

// Check 8: Order Model
echo "8. Checking Order Model... ";
$orderModel = __DIR__ . '/app/Models/Order.php';
if (file_exists($orderModel)) {
    $content = file_get_contents($orderModel);
    if (strpos($content, 'razorpay_payment_id') !== false) {
        echo "✓ PASS\n";
        echo "   Razorpay fields added to Order model\n";
        $passed++;
    } else {
        echo "✗ FAIL\n";
        echo "   Order model missing Razorpay fields in fillable array\n";
        $failed++;
    }
} else {
    echo "✗ FAIL\n";
    echo "   Order model not found\n";
    $failed++;
}

// Summary
echo "\n";
echo "╔════════════════════════════════════════════════════════╗\n";
echo "║  VERIFICATION SUMMARY                                  ║\n";
echo "╠════════════════════════════════════════════════════════╣\n";
echo "║  Passed: " . str_pad($passed, 50) . "║\n";
echo "║  Failed: " . str_pad($failed, 50) . "║\n";
echo "╚════════════════════════════════════════════════════════╝\n";

if ($failed === 0) {
    echo "\n✓ All checks passed! Razorpay integration is ready.\n\n";
    echo "Next steps:\n";
    echo "1. Test with Razorpay test credentials\n";
    echo "2. Add a product to cart\n";
    echo "3. Go to checkout and select 'Pay with Razorpay'\n";
    echo "4. Use test card: 4111111111111111\n\n";
    exit(0);
} else {
    echo "\n✗ Some checks failed. Please fix the issues above.\n\n";
    echo "For more information, see: RAZORPAY_SETUP.md\n\n";
    exit(1);
}
