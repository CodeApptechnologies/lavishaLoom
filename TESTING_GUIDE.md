# Complete Testing Guide - Razorpay Integration

## ✅ What's Already Done

- ✓ Razorpay SDK installed (manually)
- ✓ API keys configured in `.env`
- ✓ All payment controllers created
- ✓ All payment views created
- ✓ Routes configured
- ✓ Database migration file ready

## 🚀 Step 1: Run Database Migration

### Option A: Double-Click (Easiest)
1. Go to: `c:\Users\Jetesh\lavishaloom\`
2. Double-click: **`run-migration-only.bat`**
3. Wait for completion
4. Press any key to exit

### Option B: Command Line
Open Command Prompt or PowerShell where PHP is available:

```bash
cd c:\Users\Jetesh\lavishaloom
php artisan migrate
```

This adds 4 new columns to the orders table:
- `razorpay_payment_id`
- `razorpay_order_id`  
- `razorpay_signature`
- `payment_gateway_response`

## 🧪 Step 2: Start Laravel Server

### Option A: Auto (Double-Click)
1. Double-click: **`run-setup-and-test.bat`**
   - Runs migrations automatically
   - Starts Laravel server
   - Opens browser automatically

### Option B: Manual
Open Command Prompt and run:

```bash
cd c:\Users\Jetesh\lavishaloom
php artisan serve
```

Server starts at: `http://127.0.0.1:8000`

## 💳 Step 3: Test Checkout with COD

1. Go to: http://127.0.0.1:8000
2. Click on any product to view it
3. Click "Add to Cart"
4. Go to Cart (top menu)
5. Click "Proceed to Checkout"
6. Select address (or add new one)
7. Select payment method: **"Cash on Delivery"**
8. Click "Place Order"
9. ✅ You should see order confirmation page

**Expected Result:**
- Order created with status: "pending"
- Payment method: "cod"
- Payment status: "pending"

## 💳 Step 4: Test Checkout with Razorpay

1. Go to: http://127.0.0.1:8000
2. Add a product to cart
3. Go to Cart → "Proceed to Checkout"
4. Select address
5. Select payment method: **"Pay with Razorpay"**
6. Click "Place Order"
7. You'll be redirected to payment page
8. Click **"Pay ... with Razorpay"** button
9. Razorpay modal will open
10. Use test card details:
    - Card Number: `4111111111111111`
    - Expiry: `12/25`
    - CVV: `123`
    - Name: Any name
    - Email: Any email
11. Click "Pay"

**Expected Result:**
- Payment successful message
- Redirected to order confirmation page
- Order status: "paid"
- Payment ID from Razorpay stored in database

## 🧪 Test Different Razorpay Scenarios

### Successful Payment
- Card: `4111111111111111`
- Status: ✅ Payment successful

### Failed Payment (Insufficient Funds)
- Card: `4000000000000002`
- Status: ❌ Payment declined

### Failed Payment (Auth Error)
- Card: `4000002500003155`
- Status: ❌ Authentication failed

## 📊 Verification

After testing, check the database to verify payments were recorded:

```bash
php artisan tinker
```

Then run:
```php
Order::where('payment_method', 'razorpay')->get();
Order::where('payment_status', 'paid')->get();
```

## 🔍 Troubleshooting

### "PHP not found"
- Install PHP from https://www.php.net/downloads
- Add PHP to System PATH:
  1. Find PHP folder location
  2. System Properties → Environment Variables
  3. Edit PATH and add your PHP folder
  4. Restart terminal
  5. Run: `php -v` to verify

### "Database locked" error
- Close all other connections to the database
- Restart Laravel server: `php artisan serve`

### Payment not processing
- Check `.env` file has correct Razorpay keys
- Check browser console (F12) for JavaScript errors
- Check Laravel logs: `storage/logs/laravel.log`

### Orders table doesn't have Razorpay columns
- Run migration: `php artisan migrate`
- Check migration status: `php artisan migrate:status`

## 📋 Quick Reference

| Step | Command | Location |
|------|---------|----------|
| 1 | Run Migration | `run-migration-only.bat` |
| 2 | Start Server | `php artisan serve` |
| 3 | Open App | `http://127.0.0.1:8000` |
| 4 | Test COD | Add item → Checkout → COD |
| 5 | Test Razorpay | Add item → Checkout → Razorpay |

## ✅ Testing Checklist

After completing all steps, verify:

- [ ] Laravel server running without errors
- [ ] Can view products on homepage
- [ ] Can add products to cart
- [ ] Checkout page displays correctly
- [ ] Both payment methods visible (COD and Razorpay)
- [ ] COD order created successfully
- [ ] Razorpay payment button appears
- [ ] Razorpay modal opens on click
- [ ] Test card payment processes
- [ ] Order confirmation page shows after payment
- [ ] Orders table has Razorpay payment data

---

**Ready to test?** Start with Step 1 above! 🚀
