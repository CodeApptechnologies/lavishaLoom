# Razorpay Payment Integration - Complete Setup

## 📋 Overview

This document provides a complete guide to the Razorpay payment integration added to your Lavisha Loom project. The integration allows customers to pay orders using Razorpay's secure payment gateway.

## 📁 Documentation Files

Start with these files in order:

1. **README.md** (this file) - Overview and quick links
2. **QUICK_START_RAZORPAY.md** - Get started in 5 minutes
3. **RAZORPAY_SETUP.md** - Detailed setup guide
4. **RAZORPAY_INTEGRATION_SUMMARY.md** - What's been implemented
5. **RAZORPAY_FAQ_REFERENCE.md** - Common questions and solutions

## 🚀 Quick Start (2 Minutes)

### 1. Install Razorpay SDK
```bash
cd c:\Users\Jetesh\lavishaloom
composer require razorpay/razorpay
```

### 2. Add API Credentials to .env
```env
RAZORPAY_KEY_ID=your_test_key_id
RAZORPAY_KEY_SECRET=your_test_key_secret
```

Get credentials from: https://dashboard.razorpay.com/app/settings/api-keys

### 3. Run Database Migration
```bash
php artisan migrate
```

### 4. Test Payment
1. Add product to cart → Checkout → Select "Pay with Razorpay"
2. Use test card: `4111111111111111` (Exp: 12/25, CVV: 123)

Done! 🎉

## 📦 What's Included

### Backend Components
- ✅ Razorpay configuration file
- ✅ Payment controller with full payment flow
- ✅ Database migration for payment fields
- ✅ Order model updates
- ✅ Payment verification with signature validation

### Frontend Components
- ✅ Payment page view with Razorpay checkout
- ✅ Updated checkout form with Razorpay option
- ✅ Error handling and user feedback
- ✅ Success/failure notifications

### Routes
- ✅ Payment creation endpoint
- ✅ Payment verification endpoint
- ✅ Webhook endpoint
- ✅ Payment page display route

## 🔐 Security Features

- ✅ CSRF token validation
- ✅ Razorpay signature verification
- ✅ Customer data isolation
- ✅ API keys in environment variables
- ✅ Webhook signature verification
- ✅ Payment status verification before confirming

## 📊 Payment Flow

```
Customer → Checkout → Payment Page → Razorpay → Verification → Success
                                    ↓
                              (on failure)
                                  ↓
                            Payment Failed
```

## 🧪 Testing

### Test Cards
- **Success**: 4111111111111111
- **Failure**: 4000000000000002
- **Auth**: 4000002500003155

All with expiry: 12/25, CVV: 123

### Verify Installation
```bash
php verify-razorpay.php
```

## 📱 Payment Methods Now Available

1. **Cash on Delivery (COD)** - Existing, unchanged
2. **Razorpay** - New, secure online payment

Customers can choose either method during checkout.

## 🔧 Configuration

### Environment Variables
```env
RAZORPAY_KEY_ID=your_key_id        # Required
RAZORPAY_KEY_SECRET=your_secret    # Required - KEEP SECRET!
```

### Config File
Location: `config/razorpay.php`
Loads Razorpay credentials from environment

## 📂 File Structure

```
app/
├── Http/Controllers/Frontend/
│   ├── PaymentController.php (NEW)
│   └── CheckoutController.php (UPDATED)
├── Models/
│   └── Order.php (UPDATED)

config/
└── razorpay.php (NEW)

database/migrations/
└── 2026_05_26_075000_add_razorpay_fields_to_orders_table.php (NEW)

resources/views/frontend/checkout/
├── index.blade.php (UPDATED - Added Razorpay option)
└── payment.blade.php (NEW - Payment page)

routes/
└── web.php (UPDATED - Added payment routes)

Documentation/
├── QUICK_START_RAZORPAY.md
├── RAZORPAY_SETUP.md
├── RAZORPAY_INTEGRATION_SUMMARY.md
├── RAZORPAY_FAQ_REFERENCE.md
├── verify-razorpay.php
├── install-razorpay.ps1
└── install-razorpay.bat
```

## 💻 Helper Scripts

### install-razorpay.ps1 (PowerShell)
Automated installation helper for Windows PowerShell
```bash
.\install-razorpay.ps1
```

### install-razorpay.bat (Batch)
Automated installation helper for Windows Command Prompt
```bash
install-razorpay.bat
```

### verify-razorpay.php (PHP)
Verification script to check if everything is installed correctly
```bash
php verify-razorpay.php
```

## 📞 API Endpoints

| Endpoint | Method | Purpose | Auth |
|----------|--------|---------|------|
| `/checkout` | GET | Show checkout form | ✅ Customer |
| `/checkout/store` | POST | Create order | ✅ Customer |
| `/checkout/payment/{id}` | GET | Show payment page | ✅ Customer |
| `/payment/create-order` | POST | Create Razorpay order | ✅ Customer |
| `/payment/verify` | POST | Verify payment | ✅ Customer |
| `/payment/failed` | POST | Log payment failure | ✅ Customer |
| `/payment/webhook` | POST | Receive webhooks | ❌ Public |

## 🎯 Customer Journey

1. **Browse & Select** - Customer adds products to cart
2. **Checkout** - Navigates to checkout page
3. **Select Payment** - Chooses "Pay with Razorpay"
4. **Confirm** - Places order (order created with pending status)
5. **Payment Page** - Redirected to payment page
6. **Razorpay Modal** - Opens Razorpay payment form
7. **Enter Details** - Customer enters payment information
8. **Verification** - Server verifies payment signature
9. **Confirmation** - Order status updated to "paid"
10. **Success** - Shown order confirmation page

## ✅ Prerequisites

- Laravel 12.0+
- PHP 8.2+
- Composer
- Razorpay account (free at https://razorpay.com)

## 🔄 Database Changes

The migration adds these columns to the `orders` table:
- `razorpay_payment_id` - Payment ID from Razorpay
- `razorpay_order_id` - Order ID from Razorpay
- `razorpay_signature` - Signature for payment verification
- `payment_gateway_response` - Full gateway response

## 📈 Going Live Checklist

- [ ] Razorpay SDK installed and working
- [ ] Environment variables configured (with test keys first)
- [ ] Database migration run successfully
- [ ] Payment flow tested with test cards
- [ ] Error messages verified
- [ ] Orders visible in database
- [ ] Verification script passes all checks
- [ ] Razorpay test payments successful
- [ ] Switch to live API keys when ready
- [ ] Final test with real payment method (small amount)
- [ ] Set up webhook (optional but recommended)
- [ ] HTTPS enabled on production
- [ ] Error logging configured

## 🐛 Troubleshooting

### Common Issues

**Composer not found**
→ See `QUICK_START_RAZORPAY.md` Option B (manual installation)

**Class not found errors**
→ Run: `composer dump-autoload`

**Payment not verifying**
→ Check RAZORPAY_KEY_SECRET in .env is correct

**Migration not found**
→ Run: `php artisan migrate`

For more issues, see `RAZORPAY_FAQ_REFERENCE.md`

## 📚 Documentation Structure

```
RAZORPAY_SETUP.md
├── Prerequisites
├── Step 1: Install Razorpay PHP SDK
├── Step 2: Environment Configuration
├── Step 3: Run Migrations
├── Step 4: File Structure
├── Step 5: Payment Flow
├── Step 6: Testing
├── Step 7: Webhook Configuration
├── API Endpoints
├── Error Handling
├── Security Considerations
└── Troubleshooting

RAZORPAY_FAQ_REFERENCE.md
├── Installation & Setup
├── Payment Process
├── Testing
├── Security & Production
├── Troubleshooting
├── Database & Data
├── Integration with Existing Features
├── Performance & Scaling
└── Quick Reference

RAZORPAY_INTEGRATION_SUMMARY.md
├── Completed Tasks
├── Manual Steps Required
├── File Changes Summary
├── Security Features
└── Testing Checklist
```

## 🔗 External Resources

- **Razorpay**: https://razorpay.com
- **Razorpay Docs**: https://razorpay.com/docs/
- **Razorpay Dashboard**: https://dashboard.razorpay.com
- **Razorpay PHP SDK**: https://github.com/razorpay/razorpay-php
- **Laravel**: https://laravel.com

## 📞 Support

For issues:
1. Check the relevant documentation file
2. Run verification script: `php verify-razorpay.php`
3. Check Laravel logs: `storage/logs/laravel.log`
4. Review Razorpay dashboard for transaction details
5. Consult Razorpay documentation or support

## 📝 Version History

| Version | Date | Changes |
|---------|------|---------|
| 1.0 | 2026-05-26 | Initial Razorpay integration |

---

## 🎯 Next Steps

1. **Install**: Run `composer require razorpay/razorpay`
2. **Configure**: Add API keys to `.env`
3. **Migrate**: Run `php artisan migrate`
4. **Test**: Use test cards to verify the payment flow
5. **Deploy**: Switch to live keys and deploy to production

---

## 📄 Documentation Access

Access documentation by:
1. Opening files in VS Code
2. Reading in your IDE
3. Sharing with team members
4. Committing to repository (except .env)

---

**Integration Status**: ✅ Complete - Ready for installation
**Last Updated**: May 26, 2026
**Maintained By**: Lavisha Loom Development Team

---

For quick start, see: **QUICK_START_RAZORPAY.md**
