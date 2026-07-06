<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;
use App\Models\Coupon;
use Carbon\Carbon;

class CartController extends Controller
{

    public function add(Request $request, $id)
    {
        if (!auth('customer')->check()) {

            if ($request->ajax()) {
                return response()->json([
                    'redirect' => route('customer.login')
                ]);
            }

            return redirect()->route('customer.login');
        }

        $product = Product::where('id', $id)
            ->where('status', 1)
            ->firstOrFail();

        if (!$product->isInStock()) {

            if ($request->ajax()) {
                return response()->json([
                    'error' => 'Product is out of stock.'
                ]);
            }

            return redirect()->back()->with('error', 'Product is out of stock.');
        }

        $quantity = max((int)$request->input('quantity', 1), 1);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {

            $newQty = min($cart[$id]['quantity'] + $quantity, $product->stock_quantity);
            $cart[$id]['quantity'] = $newQty;

        } else {

            $cart[$id] = [
                "id"         => $product->id,
                "name"       => $product->name,
                "image"      => $product->image1,
                "quantity"   => min($quantity, $product->stock_quantity),
                "unit_price" => $product->final_price,
                "hsn_code"   => $product->hsn_code
            ];
        }

        session()->put('cart', $cart);

        session()->forget('coupon');
        session()->forget('coupons');

        return redirect()->route('cart.index')
            ->with('success', 'Product added to cart successfully.');
    }


    public function index()
    {
        $cart = session()->get('cart', []);

        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $total = 0;

        foreach ($cart as $id => $item) {
            $product = $products[$id] ?? null;
            $unitPrice = $item['unit_price'] ?? ($product->final_price ?? 0);
            $total += $unitPrice * $item['quantity'];
        }

        $discount = 0;
        $coupons = session()->get('coupons', []);
        $singleCoupon = session()->get('coupon');

        /* MULTI COUPON */
        if (!$singleCoupon) {

            foreach ($coupons as $coupon) {

                foreach ($cart as $id => $item) {

                    $product = $products[$id] ?? null;
                    $unitPrice = $item['unit_price'] ?? ($product->final_price ?? 0);
                    $itemTotal = $unitPrice * $item['quantity'];

                    $isValid = true;

                    if (!empty($coupon['product_id']) && $coupon['product_id'] != $id) {
                        $isValid = false;
                    }

                    if (!empty($coupon['category_id']) && $product && $product->category_id != $coupon['category_id']) {
                        $isValid = false;
                    }

                    if ($isValid) {
                        $discount += ($itemTotal * ($coupon['discount_percent'] ?? 0)) / 100;
                    }
                }
            }
        }

        /* RETURN COUPON (FINAL FIXED) */
        if ($singleCoupon) {

            $validAmount = 0;

            foreach ($cart as $id => $item) {

                $product = $products[$id] ?? null;
                $unitPrice = $item['unit_price'] ?? ($product->final_price ?? 0);
                $itemTotal = $unitPrice * $item['quantity'];

                $isValid = true;

                if (!empty($singleCoupon['product_id']) && $singleCoupon['product_id'] != $id) {
                    $isValid = false;
                }

                if (!empty($singleCoupon['category_id']) && $product && $product->category_id != $singleCoupon['category_id']) {
                    $isValid = false;
                }

                if ($isValid) {
                    $validAmount += $itemTotal;
                }
            }

            // 🔥 SAFE DB FETCH
            $couponModel = Coupon::where('coupon_code', $singleCoupon['code'])
                ->where('is_active', 1)
                ->first();

            if (!$couponModel) {
                session()->forget('coupon');
                $couponAmount = 0;
            } else {
               $couponAmount = (float) ($couponModel->amount ?? 0);
            }

            $discount += min($couponAmount, $validAmount);
        }

        $finalTotal = max(0, $total - $discount);

        /* AVAILABLE COUPONS */
        $customer = auth('customer')->user();

        $availableCoupons = Coupon::where('is_active', 1)
            ->where('used_count', 0)
            ->when(Schema::hasColumn('coupons', 'user_id') && $customer, function ($query) use ($customer) {
                return $query->where(function ($q) use ($customer) {
                    $q->whereNull('user_id')
                      ->orWhere('user_id', $customer->id);
                });
            })
            ->get();

        // show active coupons for customer and general active coupons,
        // actual coupon validity is still enforced on apply.

        $similarProducts = collect();
        $cartCategoryId = null;

        if ($products->isNotEmpty()) {
            $cartCategoryId = $products->groupBy('category_id')
                ->map(function ($products) {
                    return $products->count();
                })
                ->sortDesc()
                ->keys()
                ->first();
        }

        if ($cartCategoryId) {
            $similarProducts = Product::where('status', 1)
                ->where('stock_quantity', '>', 0)
                ->where('category_id', $cartCategoryId)
                ->whereNotIn('id', $productIds)
                ->latest()
                ->take(6)
                ->get();
        } else {
            $recentlyViewedIds = session('recently_viewed_products', []);
            $recommendationProduct = null;

            if (!empty($recentlyViewedIds)) {
                $recommendationProduct = Product::find($recentlyViewedIds[0]);
            }

            if (!$recommendationProduct && !empty($productIds)) {
                $recommendationProduct = Product::find($productIds[0]);
            }

            if ($recommendationProduct) {
                $similarProducts = Product::where('status', 1)
                    ->where('stock_quantity', '>', 0)
                    ->where('category_id', $recommendationProduct->category_id)
                    ->where('id', '!=', $recommendationProduct->id)
                    ->whereNotIn('id', $productIds)
                    ->latest()
                    ->take(6)
                    ->get();
            }
        }

        return view('frontend.cart.index', compact(
            'cart',
            'total',
            'discount',
            'finalTotal',
            'availableCoupons',
            'coupons',
            'singleCoupon',
            'similarProducts'
        ));
    }


    public function applyCoupon(Request $request)
    {
        $code = strtoupper($request->coupon_code);

        $coupon = Coupon::where('coupon_code', $code)
            ->where('is_active', 1)
            ->first();

        if (!$coupon) {
            return back()->with('error', 'Invalid coupon');
        }

        if ($coupon->valid_till && Carbon::now()->gt(Carbon::parse($coupon->valid_till))) {
            return back()->with('error', 'Coupon expired');
        }

        if ($coupon->is_used) {
            return back()->with('error', 'Coupon already used');
        }

        $existingSingle = session()->get('coupon');
        $existingMulti  = session()->get('coupons', []);

        if (
            ($existingSingle && !empty($existingSingle['code'])) ||
            (!empty($existingMulti))
        ) {
            return back()->with('error', 'Only one coupon allowed');
        }

        $cart = session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        $validAmount = 0;

        foreach ($cart as $id => $item) {

            $product = $products[$id] ?? null;
            $unitPrice = $item['unit_price'] ?? ($product->final_price ?? 0);
            $itemTotal = $unitPrice * $item['quantity'];

            $isValid = true;

            if ($coupon->product_id && $coupon->product_id != $id) {
                $isValid = false;
            }

            if ($coupon->category_id && $product && $product->category_id != $coupon->category_id) {
                $isValid = false;
            }

            if ($isValid) {
                $validAmount += $itemTotal;
            }
        }

        if ($validAmount <= 0) {
            return back()->with('error', 'Not applicable');
        }

        if (
    $coupon->min_order_amount > 0 &&
    $validAmount < $coupon->min_order_amount
) {
    return back()->with(
        'error',
        'Min ₹' . $coupon->min_order_amount . ' required'
    );
}

        if ($coupon->min_order_amount > 0 && $validAmount < $coupon->min_order_amount) {
            return back()->with('error', 'Min ₹' . $coupon->min_order_amount . ' required');
        }

        if ($coupon->amount) {

            if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
                return back()->with('error', 'Coupon already used');
            }

            session()->put('coupon', [
                'code' => $coupon->coupon_code,
                'amount' => (float) $coupon->amount,
                'product_id' => $coupon->product_id,
                'category_id' => $coupon->category_id
            ]);

        } else {

            session()->put('coupons', [[
                'code' => $coupon->coupon_code,
                'discount_percent' => $coupon->discount_percent,
                'product_id' => $coupon->product_id,
                'category_id' => $coupon->category_id
            ]]);
        }

        return back()->with('success', 'Coupon applied');
    }


    public function removeCoupon($code = null)
    {
        session()->forget('coupon');
        session()->forget('coupons');

        return back()->with('success', 'Coupon removed');
    }


    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return back();
        }

        $product = Product::find($id);
        if (!$product) return back();

        $newQty = max((int)$request->quantity, 1);
        $newQty = min($newQty, $product->stock_quantity);

        $cart[$id]['quantity'] = $newQty;

        session()->put('cart', $cart);

        session()->forget('coupon');
        session()->forget('coupons');

        return redirect()->route('cart.index')
            ->with('success', 'Cart updated successfully.');
    }


    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        session()->forget('coupon');
        session()->forget('coupons');

        return redirect()->route('cart.index')
            ->with('success', 'Item removed from cart.');
    }
}