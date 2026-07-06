<?php

namespace App\Http\Controllers\LavishaloomAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->paginate(10);
        return view('lavishaloom_admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $products   = Product::orderBy('name')->get(); // 🔥 NEW

        return view('lavishaloom_admin.coupons.create', compact('categories','products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'coupon_code' => 'required|string|max:50|unique:coupons,coupon_code',
            'discount_percent' => 'required|numeric|min:1|max:100',

            'category_id' => 'nullable|exists:categories,id',
            'product_id' => 'nullable|exists:products,id',

            'min_order_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',

            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',

            'is_first_order' => 'nullable|boolean',

            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $request->file('image')->store('coupons', 'public');

        Coupon::create([
            'title' => $request->title,
            'coupon_code' => strtoupper($request->coupon_code),
            'discount_percent' => $request->discount_percent,

            'category_id' => $request->category_id,
            'product_id'  => $request->product_id,

            'min_order_amount' => $request->min_order_amount ?? 0,
            'usage_limit' => $request->usage_limit,
            'used_count'  => 0,

            'is_first_order' => $request->has('is_first_order'),

            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,

            'image' => $imagePath,
            'is_active' => $request->has('is_active'),
            'show_on_home' => $request->has('show_on_home'),
        ]);

        return redirect()
            ->route('lavishaloom_admin.coupons.index')
            ->with('success', 'Coupon created successfully.');
    }

    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        $products   = Product::orderBy('name')->get(); // 🔥 NEW

        return view('lavishaloom_admin.coupons.edit', compact('coupon','categories','products'));
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'coupon_code' => 'required|string|max:50|unique:coupons,coupon_code,' . $coupon->id,
            'discount_percent' => 'required|numeric|min:1|max:100',

            'category_id' => 'nullable|exists:categories,id',
            'product_id' => 'nullable|exists:products,id',

            'min_order_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',

            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',

            'is_first_order' => 'nullable|boolean',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {

            if ($coupon->image && Storage::disk('public')->exists($coupon->image)) {
                Storage::disk('public')->delete($coupon->image);
            }

            $coupon->image = $request->file('image')->store('coupons', 'public');
        }

        $coupon->title = $request->title;
        $coupon->coupon_code = strtoupper($request->coupon_code);
        $coupon->discount_percent = $request->discount_percent;

        $coupon->category_id = $request->category_id;
        $coupon->product_id  = $request->product_id;

        $coupon->min_order_amount = $request->min_order_amount ?? 0;
        $coupon->usage_limit = $request->usage_limit;

        $coupon->is_first_order = $request->has('is_first_order');

        $coupon->start_date = $request->start_date;
        $coupon->end_date   = $request->end_date;

        $coupon->is_active = $request->has('is_active');
        $coupon->show_on_home = $request->has('show_on_home');

        $coupon->save();

        return redirect()
            ->route('lavishaloom_admin.coupons.index')
            ->with('success', 'Coupon updated successfully.');
    }

    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);

        if ($coupon->image && Storage::disk('public')->exists($coupon->image)) {
            Storage::disk('public')->delete($coupon->image);
        }

        $coupon->delete();

        return redirect()
            ->route('lavishaloom_admin.coupons.index')
            ->with('success', 'Coupon deleted successfully.');
    }
}