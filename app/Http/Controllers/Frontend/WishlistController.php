<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | View Wishlist
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $customerId = Auth::guard('customer')->id();

        $wishlistItems = Wishlist::where('customer_id', $customerId)
            ->with('product')
            ->latest()
            ->get();

        return view('customer.wishlist.index', compact('wishlistItems'));
    }

    /*
    |--------------------------------------------------------------------------
    | Add / Toggle Wishlist (AJAX Compatible)
    |--------------------------------------------------------------------------
    */
    public function add(Request $request, $id)
    {
        $customerId = Auth::guard('customer')->id();

        /* ---------------- LOGIN CHECK ---------------- */
        if (!$customerId) {

            if ($request->ajax()) {
                return response()->json([
                    'redirect' => route('customer.login')
                ]);
            }

            return redirect()->route('customer.login');
        }

        /* ---------------- PRODUCT CHECK ---------------- */
        $product = Product::where('id', $id)
            ->where('status', 1)
            ->first();

        if (!$product) {

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found.'
                ]);
            }

            return redirect()->back()->with('error', 'Product not found.');
        }

        /* ---------------- TOGGLE LOGIC ---------------- */
        $existing = Wishlist::where('customer_id', $customerId)
            ->where('product_id', $id)
            ->first();

        if ($existing) {

            $existing->delete();
            $status = 'removed';

        } else {

            Wishlist::create([
                'customer_id' => $customerId,
                'product_id'  => $id,
            ]);

            $status = 'added';
        }

        /* ---------------- COUNT RECALCULATE ---------------- */
        $wishlistCount = Wishlist::where('customer_id', $customerId)->count();

        /* ---------------- AJAX RESPONSE ---------------- */
        if ($request->ajax()) {
            return response()->json([
                'success'        => true,
                'status'         => $status,
                'wishlistCount'  => $wishlistCount
            ]);
        }

        /* ---------------- NORMAL RESPONSE ---------------- */
        return redirect()->back()->with('success', 'Wishlist updated.');
    }

    /*
    |--------------------------------------------------------------------------
    | Remove From Wishlist (Manual Remove Support)
    |--------------------------------------------------------------------------
    */
    public function remove(Request $request, $id)
    {
        $customerId = Auth::guard('customer')->id();

        if (!$customerId) {
            return redirect()->route('customer.login');
        }

        Wishlist::where('customer_id', $customerId)
            ->where('product_id', $id)
            ->delete();

        $wishlistCount = Wishlist::where('customer_id', $customerId)->count();

        if ($request->ajax()) {
            return response()->json([
                'success'        => true,
                'status'         => 'removed',
                'wishlistCount'  => $wishlistCount
            ]);
        }

        return redirect()->back()->with('success', 'Removed from wishlist.');
    }
}