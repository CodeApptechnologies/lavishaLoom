<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;
use App\Models\Order;

class PaymentController extends Controller
{
    protected ?Api $api = null;

    protected function api(): Api
    {
        if ($this->api === null) {
            $keyId = config('razorpay.key_id');
            $keySecret = config('razorpay.key_secret');

            if (empty($keyId) || empty($keySecret)) {
                throw new \RuntimeException('Razorpay API keys are not configured. Set RAZORPAY_KEY_ID and RAZORPAY_KEY_SECRET in .env');
            }

            $this->api = new Api($keyId, $keySecret);
        }

        return $this->api;
    }

    /**
     * Create Razorpay order for payment
     */
    public function createOrder(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer',
        ]);

        try {
            $order = Order::with(['customer', 'address'])
                ->where('id', $request->order_id)
                ->where('customer_id', auth('customer')->id())
                ->firstOrFail();

            if ($order->payment_status === 'paid') {
                return response()->json([
                    'success' => false,
                    'message' => 'Order already paid'
                ], 400);
            }

            // Create Razorpay order
            $razorpayOrder = $this->api()->order->create([
                'amount' => (int) round($order->total_amount * 100), // Amount in paise
                'currency' => 'INR',
                'receipt' => $order->order_number,
                'payment_capture' => 1,
                'notes' => [
                    'order_id' => $order->id,
                    'customer_id' => $order->customer_id,
                ],
            ]);

            // Update order with Razorpay order ID
            $order->update([
                'razorpay_order_id' => $razorpayOrder['id']
            ]);

            $customerName = $order->address->full_name
                ?? $order->customer->name
                ?? 'Test User';

            return response()->json([
                'success' => true,
                'razorpay_order_id' => $razorpayOrder['id'],
                'razorpay_key_id' => config('razorpay.key_id'),
                'amount' => $order->total_amount,
                'order_number' => $order->order_number,
                'customer_name' => $customerName,
                'customer_email' => $order->customer->email,
                'customer_phone' => $order->address->phone ?? $order->customer->phone ?? '',
                'checkout_methods' => config('razorpay.checkout_methods'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify and process payment
     */
    public function verifyPayment(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        try {
            // Verify signature
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ];

            $this->api()->utility->verifyPaymentSignature($attributes);

            // Find order by Razorpay order ID
            $order = Order::where('razorpay_order_id', $request->razorpay_order_id)
                ->where('customer_id', auth('customer')->id())
                ->firstOrFail();

            // Update order with payment details
            DB::beginTransaction();

            try {
                $order->update([
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature' => $request->razorpay_signature,
                    'payment_status' => 'paid',
                    'order_status' => 'confirmed',
                    'payment_gateway_response' => json_encode($attributes)
                ]);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Payment verified successfully',
                    'order_id' => $order->id
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Razorpay\Api\Errors\SignatureVerificationError $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle payment failure
     */
    public function paymentFailed(Request $request)
    {
        try {
            $order = Order::where('id', $request->order_id)
                ->where('customer_id', auth('customer')->id())
                ->firstOrFail();

            // Store error response
            if ($request->has('error')) {
                $order->update([
                    'payment_gateway_response' => json_encode($request->error)
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment failure recorded'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Webhook to handle Razorpay events
     */
    public function webhook(Request $request)
    {
        $secret = config('razorpay.key_secret');

        // Verify webhook signature
        $signature = $request->header('X-Razorpay-Signature');
        $body = $request->getContent();

        $expectedSignature = hash_hmac('sha256', $body, $secret);

        if ($signature !== $expectedSignature) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        $event = $request->json('event');
        $data = $request->json('payload.payment.entity');

        if ($event === 'payment.authorized' || $event === 'payment.captured') {
            $order = Order::where('razorpay_payment_id', $data['id'])->first();

            if ($order) {
                $order->update([
                    'payment_status' => 'paid',
                    'order_status' => 'confirmed'
                ]);
            }
        } elseif ($event === 'payment.failed') {
            $order = Order::where('razorpay_payment_id', $data['id'])->first();

            if ($order) {
                $order->update([
                    'payment_status' => 'failed',
                ]);
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
