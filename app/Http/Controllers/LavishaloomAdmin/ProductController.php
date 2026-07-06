<?php

namespace App\Http\Controllers\LavishaloomAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /* =========================
       INDEX
    ========================== */
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->get();

        $categories = Category::latest()->get();

        return view('lavishaloom_admin.products.index',
            compact('products', 'categories')
        );
    }

    /* =========================
       CREATE
    ========================== */
    public function create()
    {
        $categories = Category::where('status', 1)
            ->latest()
            ->get();

        return view('lavishaloom_admin.products.create',
            compact('categories')
        );
    }

    /* =========================
       STORE
    ========================== */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'             => 'required|exists:categories,id',
            'name'                    => 'required|string|max:255',
            'description'             => 'nullable|string',
            'category_details'        => 'nullable|array',
            'status'                  => 'nullable|boolean',
            'category_details.*'      => 'nullable|string|max:255',
            'cost_price'              => 'nullable|numeric',
            'online_price'            => 'required|numeric',
            'cod_price'               => 'nullable|numeric',
            'discount_price'          => 'nullable|numeric',
            'stock_quantity'          => 'required|integer|min:0',
        ]);

        $data = $request->except(['image1','image2','image3','image4']);

        // ✅ Category-specific details saved as JSON
        $data['category_details'] = $request->input('category_details', []);

        // ✅ Checkbox safe handling for coupon and status
        $data['coupon_applicable'] = $request->has('coupon_applicable') ? 1 : 0;
        $data['status'] = $request->has('status') ? 1 : 0;

        foreach (['image1','image2','image3','image4'] as $image) {
            if ($request->hasFile($image)) {
                $data[$image] = $request->file($image)
                    ->store('products', 'public');
            }
        }

        Product::create($data);

        return redirect()
            ->route('lavishaloom_admin.products.index')
            ->with('success', 'Product created successfully');
    }

    /* =========================
       EDIT
    ========================== */
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        $categories = Category::where('status', 1)
            ->latest()
            ->get();

        return view('lavishaloom_admin.products.edit',
            compact('product','categories')
        );
    }

    /* =========================
       UPDATE
    ========================== */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'category_id'             => 'required|exists:categories,id',
            'name'                    => 'required|string|max:255',
            'description'             => 'nullable|string',
            'category_details'        => 'nullable|array',
            'status'                  => 'nullable|boolean',
            'category_details.*'      => 'nullable|string|max:255',
            'cost_price'              => 'nullable|numeric',
            'online_price'            => 'required|numeric',
            'cod_price'               => 'nullable|numeric',
            'discount_price'          => 'nullable|numeric',
            'stock_quantity'          => 'required|integer|min:0',
        ]);

        $data = $request->except(['image1','image2','image3','image4']);

        // ✅ Category-specific details saved as JSON
        $data['category_details'] = $request->input('category_details', []);

        // ✅ Checkbox safe handling for coupon and status
        $data['coupon_applicable'] = $request->has('coupon_applicable') ? 1 : 0;
        $data['status'] = $request->has('status') ? 1 : 0;

        foreach (['image1','image2','image3','image4'] as $image) {

            if ($request->hasFile($image)) {

                if (!empty($product->$image) &&
                    Storage::disk('public')->exists($product->$image)) {

                    Storage::disk('public')->delete($product->$image);
                }

                $data[$image] = $request->file($image)
                    ->store('products', 'public');
            }
        }

        $product->update($data);

        return redirect()
            ->route('lavishaloom_admin.products.index')
            ->with('success', 'Product updated successfully');
    }

    /* =========================
       DESTROY
    ========================== */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        foreach (['image1','image2','image3','image4'] as $image) {

            if (!empty($product->$image) &&
                Storage::disk('public')->exists($product->$image)) {

                Storage::disk('public')->delete($product->$image);
            }
        }

        $product->delete();

        return redirect()
            ->route('lavishaloom_admin.products.index')
            ->with('success', 'Product deleted successfully');
    }
}