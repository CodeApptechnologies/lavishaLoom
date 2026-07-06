# Razorpay Integration - FAQ & Reference Guide

## ❓ Frequently Asked Questions

### Installation & Setup

**Q: Composer command not found - what should I do?**
A: You have three options:
1. Install Composer globally from https://getcomposer.org
2. Edit composer.json manually and add `"razorpay/razorpay": "^2.8"` to the require section, then run `composer install`
3. Run the helper script: `.\install-razorpay.ps1` (PowerShell) or `install-razorpay.bat` (CMD)

**Q: Where do I get Razorpay API keys?**
A: 
1. Go to https://dashboard.razorpay.com
2. Click on your avatar → Settings → API Keys
3. Copy Key ID and Key Secret
4. Add them to `.env`:
   ```
   RAZORPAY_KEY_ID=your_key_id
   RAZORPAY_KEY_SECRET=your_key_secret
   ```

**Q: Do I need test API keys or live keys?**
A: Start with **test keys** for development and testing. Get them from the API Keys page in test mode. Switch to **live keys** when you're ready for production.

**Q: I forgot to run migration - how do I fix it?**
A: Run this command:
```bash
php artisan migrate
```

---

### Payment Process

**Q: How does the payment flow work?**
A:
1. Customer adds products to cart
2. Customer goes to checkout
3. Customer selects "Pay with Razorpay"
4. Order is created with `payment_status: pending`
5. Customer redirected to payment page
6. Razorpay Checkout modal opens
7. Customer enters payment details
8. Payment verified on server
9. Order status updated to `paid` if verification succeeds
10. Customer redirected to order success page

**Q: Can customers still use Cash on Delivery?**
A: Yes! COD is still available as an option alongside Razorpay.

**Q: Can I process refunds through this integration?**
A: The current integration handles payments. For refunds, you'll need to:
1. Log in to Razorpay dashboard
2. Go to the specific payment
3. Click "Refund" button
4. Specify refund amount

**Q: What happens if payment verification fails?**
A: 
- Order remains with `payment_status: pending`
- Customer is shown an error message
- Customer can try paying again
- Error details are logged in database

---

### Testing

**Q: What test cards can I use?**
A: Here are common test cards:
- **Success**: 4111111111111111 (Exp: 12/25, CVV: 123)
- **Failed**: 4000000000000002 (Exp: 12/25, CVV: 123)
- **Authentication**: 4000002500003155 (Exp: 12/25, CVV: 123)

**Q: How do I test payment failure?**
A: Use test card `4000000000000002` and complete the payment. It will fail.

**Q: Can I test on localhost?**
A: Yes! Razorpay test mode works on localhost without needing ngrok or tunneling.

**Q: How do I verify everything is working?**
A: Run the verification script:
```bash
php verify-razorpay.php
```

---

### Security & Production

**Q: Is my payment data secure?**
A: Yes! The integration includes:
- CSRF token verification on all forms
- Razorpay signature verification on all payments
- API keys stored in environment variables (never in code)
- Customer isolation (users can only see their own orders)

**Q: Should I commit .env file to git?**
A: **NO!** Never commit `.env` to git. It contains sensitive API keys.
- Add `.env` to `.gitignore`
- Share `.env.example` without real credentials

**Q: What happens if my API keys are leaked?**
A: Immediately:
1. Go to Razorpay dashboard
2. Regenerate your API keys
3. Update `.env` with new keys
4. Restart your application

**Q: Can customers cheat the payment system?**
A: No. The system is secure because:
- Payment amount verified on server before processing
- Razorpay signature is mathematically verified
- Payment status only updated after verification
- Customer data is isolated

**Q: What's the difference between test and live mode?**
A:
| Feature | Test Mode | Live Mode |
|---------|-----------|-----------|
| Real money charged | ❌ No | ✅ Yes |
| Test cards work | ✅ Yes | ❌ No |
| Real cards work | ❌ No | ✅ Yes |
| Funds transferred | ❌ No | ✅ Yes |
| Use for testing | ✅ Yes | ❌ No |

---

### Troubleshooting

**Q: I see "Class Razorpay\Api\Api not found"**
A: Run:
```bash
composer dump-autoload
```
If still not working, ensure Razorpay SDK is installed:
```bash
composer require razorpay/razorpay
```

**Q: Payment says "pending" instead of "paid"**
A: 
- Check browser console for JavaScript errors (F12)
- Check Laravel logs: `storage/logs/laravel.log`
- Verify RAZORPAY_KEY_SECRET is correct in .env
- Ensure migration was run: `php artisan migrate`

**Q: I'm getting CORS errors**
A: This is usually because:
- Your domain is not whitelisted in browser
- Razorpay script not loaded properly
- Check that Razorpay CDN link is accessible

**Q: Payment verification keeps failing**
A: Check these:
1. Is RAZORPAY_KEY_SECRET correct? (Check .env)
2. Are you using test credentials for test cards?
3. Is the order ID matching in the request?
4. Check logs: `php artisan tinker` then `tail('storage/logs/laravel.log')`

**Q: Webhook not receiving events**
A: For production webhooks:
1. Your site must be publicly accessible (not localhost)
2. Add webhook URL in Razorpay dashboard
3. Verify webhook secret matches in code
4. Test using Razorpay webhook test tool

---

### Database & Data

**Q: What new columns were added to orders table?**
A:
- `razorpay_payment_id` - Razorpay payment ID
- `razorpay_order_id` - Razorpay order ID
- `razorpay_signature` - Payment signature for verification
- `payment_gateway_response` - Full response from Razorpay

**Q: Can I see payment history?**
A: Yes! Check the orders table with:
```bash
php artisan tinker
>>> DB::table('orders')->where('payment_method', 'razorpay')->get()
```

**Q: How do I query successful payments?**
A: In your Laravel code:
```php
$successfulPayments = Order::where('payment_method', 'razorpay')
    ->where('payment_status', 'paid')
    ->get();
```

---

### Integration with Existing Features

**Q: Does Razorpay work with coupons?**
A: Yes! The coupon discount is applied before payment is processed.

**Q: Does Razorpay work with GST?**
A: Yes! GST is calculated and included in the order items as usual.

**Q: Can I use Razorpay with multiple currencies?**
A: The current implementation supports INR only. To add more currencies, modify the PaymentController.

---

### Performance & Scaling

**Q: Will this affect website performance?**
A: Minimal impact:
- Razorpay script loaded from CDN (cached by browser)
- Payment processing happens asynchronously
- No additional database queries on checkout

**Q: Can I handle high transaction volumes?**
A: Yes! The implementation is stateless and can scale with your infrastructure. For very high volumes, consider:
- Database indexes on `razorpay_payment_id`
- Caching payment verification responses
- Queue webhook processing

---

### Migration & Upgrades

**Q: How do I migrate from "online" payment method to "razorpay"?**
A: The checkout form was updated. Old orders with payment_method='online' will remain unchanged.

**Q: Can I have multiple payment gateways?**
A: Yes! You can add more payment controllers and routes for other gateways (Stripe, PayPal, etc.). Each would have its own controller and routes.

---

## 📋 Quick Reference

### Key Files & Their Purpose

| File | Purpose | Modified |
|------|---------|----------|
| `config/razorpay.php` | Config management | ✨ New |
| `.env` | API credentials | ⚠️ Manual |
| `routes/web.php` | Payment routes | ✏️ Modified |
| `app/Http/Controllers/Frontend/PaymentController.php` | Payment logic | ✨ New |
| `app/Http/Controllers/Frontend/CheckoutController.php` | Checkout flow | ✏️ Modified |
| `resources/views/frontend/checkout/payment.blade.php` | Payment UI | ✨ New |
| `app/Models/Order.php` | Order model | ✏️ Modified |
| Database migrations | Schema changes | ✨ New |

### Key Routes

| Route | Method | Purpose |
|-------|--------|---------|
| `/checkout` | GET | Show checkout form |
| `/checkout/store` | POST | Create order |
| `/checkout/payment/{id}` | GET | Show payment page |
| `/payment/create-order` | POST | Create Razorpay order |
| `/payment/verify` | POST | Verify payment |
| `/payment/failed` | POST | Handle failure |
| `/payment/webhook` | POST | Receive webhooks |

### Key Configuration

```env
RAZORPAY_KEY_ID=your_test_key
RAZORPAY_KEY_SECRET=your_test_secret
```

### Database Columns Added

```
razorpay_payment_id      STRING    Nullable
razorpay_order_id        STRING    Nullable
razorpay_signature       STRING    Nullable
payment_gateway_response TEXT      Nullable
```

---

## 📞 Getting More Help

1. **Razorpay Official Docs**: https://razorpay.com/docs/
2. **GitHub Repository**: https://github.com/razorpay/razorpay-php
3. **Razorpay Support**: https://razorpay.com/support/
4. **Laravel Docs**: https://laravel.com/docs
5. **Project Documentation**: See RAZORPAY_SETUP.md

---

## 📝 Checklist Before Going Live

- [ ] Razorpay SDK installed
- [ ] API keys configured in .env
- [ ] Migration run successfully
- [ ] Payment flow tested with test cards
- [ ] Coupon discounts working
- [ ] Order confirmation emails working
- [ ] Orders table has Razorpay columns
- [ ] .env added to .gitignore
- [ ] Switched to live API keys
- [ ] Tested with real payment method
- [ ] Error messages clear and helpful
- [ ] Logs reviewed and working
- [ ] HTTPS enabled on production
- [ ] Webhook configured (optional but recommended)
- [ ] Payment disputes handled procedure established

---

**Last Updated**: May 26, 2026
**Version**: 1.0
