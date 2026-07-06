# Quick Start - Razorpay Integration

## 🚀 5-Minute Quick Start

### Step 1: Install Razorpay SDK

**Option A: Using Composer (Recommended)**
```bash
cd c:\Users\Jetesh\lavishaloom
composer require razorpay/razorpay
```

**Option B: If Composer Command Not Found**
1. Open `composer.json` in your project
2. Find the `"require"` section
3. Add this line:
```json
"razorpay/razorpay": "^2.8"
```
4. Then run:
```bash
composer install
```

**Option C: Use Installation Helper Scripts**
```bash
# PowerShell
.\install-razorpay.ps1

# Command Prompt
install-razorpay.bat
```

### Step 2: Add Environment Variables

Edit `.env` file:
```env
RAZORPAY_KEY_ID=rzp_test_XXXXXXXXXXXX
RAZORPAY_KEY_SECRET=wBIXXXXXXXXXXXXXXXXXXXX
```

Get these from: https://dashboard.razorpay.com/app/settings/api-keys

### Step 3: Run Migration

```bash
php artisan migrate
```

### Step 4: Test Payment

1. Add product to cart
2. Go to checkout
3. Select "Pay with Razorpay"
4. Use test card: `4111111111111111`
   - Expiry: 12/25
   - CVV: 123

---

## ✅ Verification Checklist

Run these commands to verify everything is set up:

```bash
# Check if Razorpay SDK is installed
php artisan tinker
>>> $api = new Razorpay\Api\Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));
>>> echo "✓ Razorpay API initialized successfully";

# Check if configuration is loaded
>>> config('razorpay')

# Check if migration was run
>>> Schema::hasColumn('orders', 'razorpay_payment_id')

# Exit tinker
>>> exit
```

---

## 🔧 Configuration Files

All configuration files are ready:

| File | Purpose | Status |
|------|---------|--------|
| `config/razorpay.php` | Razorpay config | ✅ Created |
| `.env` | API Keys | ⚠️ Needs credentials |
| Database migration | Razorpay fields | ✅ Ready to run |
| Routes | Payment endpoints | ✅ Added |
| Controllers | Payment logic | ✅ Created |
| Views | Payment UI | ✅ Created |

---

## 📱 Test Cards

### Successful Payment
- Number: `4111111111111111`
- Expiry: `12/25`
- CVV: `123`

### Failed Payment (Insufficient Funds)
- Number: `4000000000000002`
- Expiry: `12/25`
- CVV: `123`

### Failed Payment (Authentication)
- Number: `4000002500003155`
- Expiry: `12/25`
- CVV: `123`

---

## 🐛 Troubleshooting

### "composer not found"
```bash
# Try using php directly
php composer.phar require razorpay/razorpay

# Or edit composer.json manually (see Option B above)
```

### "Class 'Razorpay\Api\Api' not found"
```bash
# Reload autoloader
composer dump-autoload

# Run migrations if not done
php artisan migrate
```

### "RAZORPAY_KEY_ID is empty"
```
Edit .env and add your credentials
RAZORPAY_KEY_ID=your_key_id
RAZORPAY_KEY_SECRET=your_key_secret
```

### Payment verification fails
- Check if RAZORPAY_KEY_SECRET is correct in .env
- Check Laravel logs: `storage/logs/laravel.log`
- Check browser console for JavaScript errors

---

## 📚 File Structure

```
lavishaloom/
├── app/
│   ├── Http/Controllers/Frontend/
│   │   ├── CheckoutController.php (✏️ Modified)
│   │   └── PaymentController.php (✨ New)
│   └── Models/
│       └── Order.php (✏️ Modified)
├── config/
│   └── razorpay.php (✨ New)
├── database/
│   └── migrations/
│       └── 2026_05_26_075000_add_razorpay_fields_to_orders_table.php (✨ New)
├── resources/
│   └── views/
│       └── frontend/checkout/
│           ├── index.blade.php (✏️ Modified)
│           └── payment.blade.php (✨ New)
├── routes/
│   └── web.php (✏️ Modified)
├── RAZORPAY_SETUP.md (✨ New - Full Guide)
├── RAZORPAY_INTEGRATION_SUMMARY.md (✨ New - Summary)
├── install-razorpay.bat (✨ New - Windows Helper)
└── install-razorpay.ps1 (✨ New - PowerShell Helper)
```

---

## 🎯 Payment Flow Diagram

```
Customer          Checkout         Razorpay          Your Server
   |                  |                 |                  |
   |---Place Order--->|                 |                  |
   |                  |---Create Order->|                  |
   |                  |                 |                  |
   |                  |<--Order ID------|                  |
   |                  |                 |                  |
   |<--Payment Page---|                 |                  |
   |                  |                 |                  |
   |--Submit Payment->|---Pay---------->|                  |
   |                  |                 |                  |
   |                  |<--Response------|                  |
   |                  |                 |--Verify Sign---->|
   |                  |                 |                  |
   |                  |                 |<--Verify OK-----|
   |                  |                 |                  |
   |<--Success Page<--|                 |                  |
   |                  |                  |--Update Order--->|
```

---

## 🔒 Security Notes

✅ **Implemented:**
- CSRF token verification
- Razorpay signature verification
- Customer isolation
- API keys in environment variables
- Webhook signature verification

⚠️ **Remember:**
- Never commit `.env` to git
- Keep API keys secret
- Always verify signatures server-side
- Monitor payment logs

---

## 📞 Need Help?

1. Check `RAZORPAY_SETUP.md` for detailed setup
2. Review `RAZORPAY_INTEGRATION_SUMMARY.md` for completed tasks
3. Check Laravel logs: `storage/logs/laravel.log`
4. Visit Razorpay docs: https://razorpay.com/docs/

---

**Status**: Ready for Razorpay SDK installation
**Last Updated**: May 26, 2026
