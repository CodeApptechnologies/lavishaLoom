<?php

return [
    'key_id' => env('RAZORPAY_KEY_ID', env('RAZORPAY_KEY', '')),
    'key_secret' => env('RAZORPAY_KEY_SECRET', env('RAZORPAY_SECRET', '')),

    /*
    | Leave all methods enabled in checkout unless you override via .env.
    | Restricting to card-only can surface "international cards" errors on some accounts.
    */
    'checkout_methods' => [
        'card' => env('RAZORPAY_CHECKOUT_CARD', true),
        'upi' => env('RAZORPAY_CHECKOUT_UPI', true),
        'netbanking' => env('RAZORPAY_CHECKOUT_NETBANKING', true),
        'wallet' => env('RAZORPAY_CHECKOUT_WALLET', true),
        'emi' => false,
        'paylater' => false,
    ],
];
