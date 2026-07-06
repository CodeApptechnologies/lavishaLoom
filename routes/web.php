<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Frontend\ProductController as FrontProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\PolicyController;
use App\Http\Controllers\Frontend\BlogController as FrontBlogController;

use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\CustomerOrdersController;
use App\Http\Controllers\Customer\CustomerAddressController;
use App\Http\Controllers\Customer\ChatController as CustomerChatController;

use App\Http\Controllers\LavishaloomAdmin\AuthController;
use App\Http\Controllers\LavishaloomAdmin\CategoryController;
use App\Http\Controllers\LavishaloomAdmin\ProductController;
use App\Http\Controllers\LavishaloomAdmin\UserController;
use App\Http\Controllers\LavishaloomAdmin\OrderController;
use App\Http\Controllers\LavishaloomAdmin\AdminAnalyticsController;
use App\Http\Controllers\LavishaloomAdmin\ExportController;
use App\Http\Controllers\LavishaloomAdmin\InvoiceController;
use App\Http\Controllers\LavishaloomAdmin\OrderManagementController;
use App\Http\Controllers\LavishaloomAdmin\CouponController;
use App\Http\Controllers\LavishaloomAdmin\DealController;
use App\Http\Controllers\LavishaloomAdmin\BlogController;
use App\Http\Controllers\LavishaloomAdmin\ChatController;
use Illuminate\Support\Facades\Mail;

/*
|--------------------------------------------------------------------------
| FIX LOGIN REDIRECT
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return redirect()->route('lavishaloom_admin.login');
})->name('login');

/*
|--------------------------------------------------------------------------
| PAYMENT WEBHOOK (No Auth Required)
|--------------------------------------------------------------------------
*/

Route::post('/payment/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');

Route::get('/mail/test/{email?}', function ($email = null) {
    $email = $email ?: config('mail.from.address');

    try {
        Mail::raw("This is a test email from Lavisha Loom. If you receive this message, SMTP is configured correctly.", function ($message) use ($email) {
            $message->to($email)
                    ->subject('Lavisha Loom SMTP Test Email');
        });

        return response("Test email sent to {$email}", 200);
    } catch (\Throwable $e) {
        return response("Mail test failed: " . $e->getMessage(), 500);
    }
})->name('mail.test');

/*
|--------------------------------------------------------------------------
| FRONTEND ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [FrontProductController::class, 'index'])->name('home');

Route::get('/category/{slug}', [FrontProductController::class, 'categoryProducts'])->name('category.products');
Route::get('/product/{slug}', [FrontProductController::class, 'show'])->name('product.show');
Route::get('/search', [SearchController::class, 'index'])->name('search');

Route::get('/privacy-policy', [PolicyController::class, 'privacy'])->name('policies.privacy');
Route::get('/terms-and-conditions', [PolicyController::class, 'terms'])->name('policies.terms');
Route::get('/shipping-policy', [PolicyController::class, 'shipping'])->name('policies.shipping');
Route::get('/return-policy', [PolicyController::class, 'returnPolicy'])->name('policies.return');
Route::get('/refund-and-cancellation-policy', [PolicyController::class, 'refund'])->name('policies.refund');

/*
|--------------------------------------------------------------------------
| BLOG ROUTES (FRONTEND)
|--------------------------------------------------------------------------
*/

Route::get('/blogs', [FrontBlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/{slug}', [FrontBlogController::class, 'show'])->name('blogs.show');

/*
|--------------------------------------------------------------------------
| CART ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

Route::post('/add-to-cart/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.applyCoupon');
Route::post('/cart/remove-coupon', [CartController::class, 'removeCoupon'])->name('cart.removeCoupon');

/*
|--------------------------------------------------------------------------
| CUSTOMER FORGOT PASSWORD
|--------------------------------------------------------------------------
*/

Route::prefix('customer')->name('customer.')->group(function () {

    Route::get('/forgot-password', function () {
        return view('auth.passwords.email');
    })->name('password.request');

    Route::post('/forgot-password', function (\Illuminate\Http\Request $request) {

        $request->validate([
            'email' => 'required|email'
        ]);

        $customer = \App\Models\Customer::where('email', $request->email)->first();

        if (!$customer) {
            return back()->withErrors(['email' => 'Email not found']);
        }

        session([
            'password_reset.customer_id' => $customer->id,
            'password_reset.email' => $customer->email,
            'password_reset.verified_phone' => false,
            'password_reset.verified_question' => false,
        ]);

        return redirect()->route('customer.password.phone');
    })->name('password.email');

    Route::get('/forgot-password/phone', function () {
        if (!session('password_reset.customer_id')) {
            return redirect()->route('customer.password.request');
        }

        return view('auth.passwords.phone', [
            'email' => session('password_reset.email'),
        ]);
    })->name('password.phone');

    Route::post('/forgot-password/phone', function (\Illuminate\Http\Request $request) {

        $request->validate([
            'phone' => 'required'
        ]);

        $customer = \App\Models\Customer::find(session('password_reset.customer_id'));

        if (!$customer || $customer->phone !== $request->phone) {
            return back()->withErrors(['phone' => 'Phone number does not match'])->withInput();
        }

        session(['password_reset.verified_phone' => true]);

        return redirect()->route('customer.password.question');
    })->name('password.phone.verify');

    Route::get('/forgot-password/security-question', function () {
        if (!session('password_reset.customer_id') || !session('password_reset.verified_phone')) {
            return redirect()->route('customer.password.request');
        }

        $customer = \App\Models\Customer::find(session('password_reset.customer_id'));

        if (!$customer) {
            return redirect()->route('customer.password.request');
        }

        return view('auth.passwords.security-question', [
            'question' => $customer->security_question,
            'email' => $customer->email,
        ]);
    })->name('password.question');

    Route::post('/forgot-password/security-question', function (\Illuminate\Http\Request $request) {

        $request->validate([
            'security_answer' => 'required|string'
        ]);

        $customer = \App\Models\Customer::find(session('password_reset.customer_id'));

        if (!$customer || !session('password_reset.verified_phone')) {
            return redirect()->route('customer.password.request');
        }

        $submittedRaw = trim($request->security_answer);
        $submittedNormalized = mb_strtolower($submittedRaw, 'UTF-8');

        $hash = $customer->security_answer;

        $isMatch = false;

        if ($hash && \Illuminate\Support\Facades\Hash::check($submittedNormalized, $hash)) {
            $isMatch = true;
        } elseif ($hash && \Illuminate\Support\Facades\Hash::check($submittedRaw, $hash)) {
            // Legacy storage may have hashed the raw answer.
            $customer->security_answer = $submittedNormalized;
            $customer->save();
            $isMatch = true;
        }

        if (!$isMatch) {
            return back()->withErrors(['security_answer' => 'Incorrect answer'])->withInput();
        }

        session(['password_reset.verified_question' => true]);

        return redirect()->route('customer.password.reset');
    })->name('password.question.verify');

    Route::get('/reset-password', function () {
        if (!session('password_reset.customer_id') || !session('password_reset.verified_question')) {
            return redirect()->route('customer.password.request');
        }

        return view('auth.passwords.reset', [
            'email' => session('password_reset.email'),
        ]);
    })->name('password.reset');

    Route::post('/reset-password', function (\Illuminate\Http\Request $request) {

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($request->email !== session('password_reset.email')) {
            return back()->withErrors(['email' => 'Email does not match the verified account']);
        }

        if (!session('password_reset.verified_question')) {
            return redirect()->route('customer.password.request');
        }

        $customer = \App\Models\Customer::find(session('password_reset.customer_id'));

        if (!$customer) {
            return redirect()->route('customer.password.request');
        }

        $customer->password = $request->password;
        $customer->save();

        session()->forget('password_reset');

        \Illuminate\Support\Facades\Auth::guard('customer')->login($customer);

        return redirect()->route('home')
            ->with('success', 'Password reset successful! You are now logged in.');
    })->name('password.update');

});
/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (IMPORTANT 🔥)
|--------------------------------------------------------------------------
*/

Route::prefix('lavishaloom-admin')->name('lavishaloom_admin.')->group(function () {

    Route::get('/orders/manage', [OrderManagementController::class, 'index'])
        ->name('orders.manage');

});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED CUSTOMER FEATURES
|--------------------------------------------------------------------------
*/

Route::middleware('auth:customer')->group(function () {

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add/{id}', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::post('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/store', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/payment/{id}', [CheckoutController::class, 'payment'])->name('checkout.payment');

    Route::post('/payment/create-order', [PaymentController::class, 'createOrder'])->name('payment.createOrder');
    Route::post('/payment/verify', [PaymentController::class, 'verifyPayment'])->name('payment.verify');
    Route::post('/payment/failed', [PaymentController::class, 'paymentFailed'])->name('payment.failed');

    Route::get('/order-success/{id}', [CheckoutController::class, 'success'])->name('order.success');
    Route::get('/order-invoice/{id}', [CheckoutController::class, 'downloadInvoice'])->name('order.invoice');
    

    });

/*
|--------------------------------------------------------------------------
| CUSTOMER AUTH & DASHBOARD
|--------------------------------------------------------------------------
*/

Route::prefix('customer')->name('customer.')->group(function () {

    Route::middleware('guest:customer')->group(function () {

        Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.submit');

        Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth:customer')->group(function () {

        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard-data', [CustomerDashboardController::class, 'getDashboardData'])->name('dashboard.data');

        Route::get('/chat/session', [CustomerChatController::class, 'getSession'])->name('chat.session');
        Route::post('/chat/messages', [CustomerChatController::class, 'sendMessage'])->name('chat.messages.send');
        Route::get('/chat/messages', [CustomerChatController::class, 'fetchMessages'])->name('chat.messages.fetch');
        Route::post('/chat/end', [CustomerChatController::class, 'endSession'])->name('chat.end');

        Route::get('/orders', [CustomerOrdersController::class, 'index'])->name('orders');

        Route::get('/addresses', [CustomerAddressController::class, 'index'])->name('addresses');
        Route::get('/addresses/create', [CustomerAddressController::class, 'create'])->name('addresses.create');
        Route::get('/addresses/edit/{id}', [CustomerAddressController::class, 'edit'])->name('addresses.edit');

        Route::post('/addresses/store', [CustomerAddressController::class, 'store'])->name('addresses.store');
        Route::post('/addresses/update/{id}', [CustomerAddressController::class, 'update'])->name('addresses.update');
        Route::delete('/addresses/delete/{id}', [CustomerAddressController::class, 'destroy'])->name('addresses.delete');

        Route::post('/orders/{id}/cancel', [CustomerDashboardController::class, 'cancelOrder'])->name('orders.cancel');
        // ✅ FORM OPEN
Route::get('/orders/{id}/return', 
    [CustomerDashboardController::class, 'showReturnForm']
)->name('orders.return.form');

// ✅ FORM SUBMIT
Route::post('/orders/{id}/return', 
    [CustomerDashboardController::class, 'requestReturn']
)->name('orders.return');
        Route::post('/orders/{id}/exchange', [CustomerDashboardController::class, 'requestExchange'])->name('orders.exchange');
        Route::get('/orders/{order}/review/{product}',
    [CustomerDashboardController::class, 'showReviewForm']
)->name('review.form');

Route::post('/orders/{order}/review/{product?}',
    [CustomerDashboardController::class, 'submitReview']
)->name('review.submit');

        Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
    });
});

/*
|--------------------------------------------------------------------------
| CUSTOMER EMAIL VERIFICATION (FIRST)
|--------------------------------------------------------------------------
*/

Route::get('/customer/email/verify/{id}/{hash}', function ($id, $hash) {

    $customer = \App\Models\Customer::find($id);

    if (!$customer) {
        return redirect()->route('customer.login')->with('error', 'Invalid user');
    }

    if (sha1($customer->email) !== $hash) {
        return redirect()->route('customer.login')->with('error', 'Invalid verification link');
    }

    if (!$customer->email_verified_at) {
        $customer->email_verified_at = now();
        $customer->save();
    }

    \Illuminate\Support\Facades\Auth::guard('customer')->login($customer);

    return redirect()->route('home')->with('success', 'Email verified & logged in successfully!');

})->name('customer.verification.verify');

/*
|--------------------------------------------------------------------------
| RESEND VERIFICATION
|--------------------------------------------------------------------------
*/

Route::post('/customer/resend-verification', function (\Illuminate\Http\Request $request) {

    $customer = \App\Models\Customer::where('email', $request->email)->first();

    if (!$customer) {
        return back()->withErrors(['email' => 'User not found']);
    }

    if ($customer->email_verified_at) {
        return back()->with('success', 'Email already verified!');
    }

    $verificationLink = $customer->getVerificationLink();

    Mail::send('emails.verify', [
        'name' => $customer->name,
        'link' => $verificationLink
    ], function ($message) use ($customer) {
        $message->to($customer->email)
            ->subject('Verify Your Email - Lavisha Loom');
    });

    return back()->with('success', 'Verification email resent successfully!');

})->name('customer.resend.verification');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('lavishaloom-admin')->name('lavishaloom_admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth:lavishaloom_admin')->group(function () {

        Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
        Route::get('/chats', [ChatController::class, 'index'])->name('chats.index');
        Route::get('/chats/{chat}', [ChatController::class, 'show'])->name('chats.show');
        Route::get('/chats/{chat}/messages', [ChatController::class, 'fetchMessages'])->name('chats.messages.fetch');
        Route::post('/chats/{chat}/messages', [ChatController::class, 'sendMessage'])->name('chats.messages.send');
        Route::post('/chats/{chat}/end', [ChatController::class, 'end'])->name('chats.end');
        Route::get('/chats/notifications', [ChatController::class, 'notifications'])->name('chats.notifications');
        Route::get('dashboard-analytics', [AdminAnalyticsController::class, 'dashboard'])->name('dashboard.analytics');

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::resource('users', UserController::class);
        Route::resource('categories', CategoryController::class);

        Route::post('/categories/bulk-delete', [CategoryController::class, 'bulkDelete'])->name('categories.bulkDelete');
        Route::post('/categories/bulk-restore', [CategoryController::class, 'bulkRestore'])->name('categories.bulkRestore');
        Route::post('/categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('categories.toggleStatus');

        Route::get('/categories/trash', [CategoryController::class, 'trash'])->name('categories.trash');
        Route::post('/categories/{id}/restore', [CategoryController::class, 'restore'])->name('categories.restore');
        Route::delete('/categories/{id}/force-delete', [CategoryController::class, 'forceDelete'])->name('categories.forceDelete');

        Route::resource('products', ProductController::class);
        Route::resource('coupons', CouponController::class);
        Route::resource('deals', DealController::class);
        Route::resource('blogs', BlogController::class);
        Route::post('/blogs/dummy-publish', [BlogController::class, 'dummyPublish'])->name('blogs.dummyPublish');
        Route::post('/blogs/{blog}/toggle', [BlogController::class, 'toggle'])->name('blogs.toggle');

        Route::get('/orders/tracking-details', [OrderController::class, 'trackingIndex'])
            ->name('orders.tracking.index');
        Route::post('/orders/tracking-details', [OrderController::class, 'saveTracking'])
            ->name('orders.tracking.save');
        Route::resource('orders', OrderController::class)->only(['show']);
        Route::get('/orders', [OrderManagementController::class, 'index'])
    ->name('orders.index');
        Route::post('/orders/{id}/approve-return', 
    [OrderController::class, 'approveReturn']
)->name('orders.return.approve');

Route::post('/orders/{id}/decline-return', 
    [OrderController::class, 'declineReturn']
)->name('orders.return.decline');

        Route::get('/orders/manage', [OrderManagementController::class, 'index'])->name('orders.manage');

        Route::post('/orders/manage/update/{id}', 
    [OrderManagementController::class, 'updateStatus']
)->name('orders.manage.update');
Route::post('/orders/payment-update/{id}', 
    [OrderManagementController::class, 'updatePaymentStatus']
)->name('orders.payment.update');

        Route::get('/orders/{order}/shipping-label', 
            [OrderManagementController::class, 'downloadLabel']
        )->name('orders.shipping.label');
        Route::get('/orders/{id}/invoice', 
    [OrderController::class, 'downloadInvoice']
)->name('orders.invoice');

        // Admin update tracking
        Route::post('/orders/{id}/tracking', [OrderController::class, 'updateTracking'])
            ->name('orders.tracking.update');

        /* ================= INVOICE ================= */

        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');

        Route::get('/invoice-generator', [InvoiceController::class, 'index'])->name('invoice.generator.index');
        Route::get('/invoice-generator/create', [InvoiceController::class, 'create'])->name('invoice.generator.create');
        Route::post('/invoice-generator/store', [InvoiceController::class, 'store'])->name('invoice.generator.store');
        Route::get('/invoice-generator/{id}', [InvoiceController::class, 'show'])->name('invoice.generator.show');

        Route::get('/invoice-generator/{id}/pdf/{type?}', 
            [InvoiceController::class, 'downloadPdf']
        )->name('invoice.pdf');

        /* ✅ ORDER INVOICE (FIXED PROPERLY) */
       
    });
});

/*
|--------------------------------------------------------------------------
| CUSTOMER EMAIL VERIFICATION (SECOND)
|--------------------------------------------------------------------------
*/

Route::get('/customer/email/verify/{id}/{hash}', function ($id, $hash) {

    $customer = \App\Models\Customer::find($id);

    if (!$customer) {
        return redirect()->route('customer.login')->with('error', 'Invalid user');
    }

    if (sha1($customer->email) !== $hash) {
        return redirect()->route('customer.login')->with('error', 'Invalid verification link');
    }

    if ($customer->email_verified_at) {
        return redirect()->route('customer.login')->with('success', 'Email already verified!');
    }

    $customer->email_verified_at = now();
    $customer->save();

    return redirect()->route('customer.login')->with('success', 'Email verified successfully!');

});