# Razorpay Integration Setup Guide

This guide explains how to complete the Razorpay payment integration in your Laravel project.

## Prerequisites

- Laravel 12.0+
- PHP 8.2+
- Razorpay account (https://razorpay.com)

## Step 1: Install Razorpay PHP SDK

### Using Composer (Recommended)

```bash
composer require razorpay/razorpay
```

### If Composer is not in PATH

If you get a `CommandNotFoundException` error, you can:

1. **Use PHP directly with composer.phar** (if available):
```bash
php composer.phar require razorpay/razorpay
```

2. **Or manually install** by editing `composer.json`:

Add this to your `require` section in `composer.json`:
```json
"razorpay/razorpay": "^2.8"
```

Then run:
```bash
composer install
```

3. **Or download manually** from [Razorpay PHP SDK GitHub](https://github.com/razorpay/razorpay-php):
   - Clone or download the SDK
   - Place it in a custom directory (e.g., `vendor/razorpay/`)
   - Update your autoloading in `composer.json` if needed

## Step 2: Environment Configuration

Add your Razorpay credentials to your `.env` file:

```env
RAZORPAY_KEY_ID=your_razorpay_key_id_here
RAZORPAY_KEY_SECRET=your_razorpay_key_secret_here
```

### Get Your Credentials

1. Go to https://dashboard.razorpay.com
2. Log in to your account
3. Navigate to **Settings > API Keys**
4. Copy your **Key ID** and **Key Secret**
5. Keep them safe and never commit them to your repository

## Step 3: Run Migrations

Apply the database migration to add Razorpay fields to the orders table:

```bash
php artisan migrate
```

This will add the following columns to the `orders` table:
- `razorpay_payment_id`
- `razorpay_order_id`
- `razorpay_signature`
- `payment_gateway_response`

## Step 4: File Structure

The following files have been created/modified:

### New Files Created:
1. **config/razorpay.php** - Razorpay configuration file
2. **app/Http/Controllers/Frontend/PaymentController.php** - Payment processing controller
3. **resources/views/frontend/checkout/payment.blade.php** - Payment page view
4. **database/migrations/2026_05_26_075000_add_razorpay_fields_to_orders_table.php** - Migration file

### Modified Files:
1. **app/Http/Controllers/Frontend/CheckoutController.php** - Updated to handle Razorpay
2. **app/Models/Order.php** - Added new fields to fillable array
3. **routes/web.php** - Added payment routes
4. **resources/views/frontend/checkout/index.blade.php** - Updated payment method options

## Step 5: Payment Flow

The integration follows this flow:

1. **Customer Checkout**: Customer selects "Pay with Razorpay" as payment method
2. **Order Creation**: Order is created with `payment_status: pending`
3. **Payment Page**: Customer is redirected to `/checkout/payment/{order_id}`
4. **Razorpay Checkout**: Customer enters payment details in Razorpay modal
5. **Payment Verification**: Server verifies payment signature
6. **Order Confirmation**: If verified, order status is updated to "paid"

## Step 6: Testing

### Test Mode

Use Razorpay's test credentials to test the payment flow:

**Test Card:**
- Number: 4111111111111111
- Expiry: 12/25
- CVV: 123

### Live Mode

Once testing is complete, switch to your live Razorpay API keys in the `.env` file.

## Step 7: Webhook Configuration (Optional)

For production, set up webhooks to handle asynchronous payment notifications:

1. Go to https://dashboard.razorpay.com
2. Navigate to **Settings > Webhooks**
3. Add webhook URL:
   ```
   https://yourdomain.com/payment/webhook
   ```
4. Select events: `payment.authorized`, `payment.captured`, `payment.failed`
5. Add the webhook secret to your `.env`:
   ```env
   RAZORPAY_WEBHOOK_SECRET=your_webhook_secret
   ```

## API Endpoints

### Payment Routes

- **POST** `/payment/create-order` - Create Razorpay order
- **POST** `/payment/verify` - Verify payment signature
- **POST** `/payment/failed` - Log payment failure
- **POST** `/payment/webhook` - Webhook for async events

### Checkout Routes

- **GET** `/checkout` - Checkout form
- **POST** `/checkout/store` - Process checkout
- **GET** `/checkout/payment/{id}` - Payment page

## Error Handling

The integration includes comprehensive error handling:

1. **Invalid Signature**: Payment is rejected if signature doesn't match
2. **Duplicate Payment**: Already paid orders are redirected to success page
3. **Network Errors**: User-friendly error messages are displayed
4. **Failed Payments**: Payment failures are logged in the database

## Security Considerations

1. **API Keys**: Never expose your `RAZORPAY_KEY_SECRET` in frontend code
2. **CSRF Protection**: All payment routes include CSRF token verification
3. **Signature Verification**: All payments are verified using Razorpay signatures
4. **Payment Status**: Order payment status is only updated after verification
5. **Customer Isolation**: Users can only access their own orders

## Troubleshooting

### Issue: "Command not found: composer"
**Solution**: 
- Use full path: `php composer.phar require razorpay/razorpay`
- Or use WSL/PHP path if installed

### Issue: "Class 'Razorpay\Api\Api' not found"
**Solution**:
- Run `composer dump-autoload`
- Ensure migration has been run: `php artisan migrate`

### Issue: "Signature Verification Error"
**Solution**:
- Verify `RAZORPAY_KEY_SECRET` is correct
- Check that order ID matches in request
- Ensure payment data hasn't been tampered with

### Issue: "Payment goes to pending but never updates"
**Solution**:
- Check browser console for JavaScript errors
- Verify Razorpay API keys are correct
- Check server logs: `tail -f storage/logs/laravel.log`

## Testing Webhook

To test webhook locally, you can use:
- **ngrok**: https://ngrok.com/ (expose local server to internet)
- **Postman**: Manually send webhook requests

Example webhook payload:
```json
{
  "event": "payment.captured",
  "payload": {
    "payment": {
      "entity": {
        "id": "pay_xxxxx",
        "status": "captured"
      }
    }
  }
}
```

## Additional Resources

- [Razorpay Documentation](https://razorpay.com/docs/)
- [Razorpay PHP SDK GitHub](https://github.com/razorpay/razorpay-php)
- [Laravel Payments Best Practices](https://laravel.com/)

## Support

For issues or questions:
1. Check Razorpay logs at https://dashboard.razorpay.com/app/payments
2. Review server logs: `storage/logs/laravel.log`
3. Refer to Razorpay documentation: https://razorpay.com/docs/api/payments/

---

**Last Updated**: May 26, 2026
