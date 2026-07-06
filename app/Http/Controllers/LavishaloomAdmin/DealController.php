<?php

namespace App\Http\Controllers\LavishaloomAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Deal;
use App\Models\Product;

class DealController extends Controller
{
    public function index()
    {
        $deals = Deal::with('product')->latest()->get();

        return view(
            'lavishaloom-admin.deals.index',
            compact('deals')
        );
    }

    public function create()
    {
        $products = Product::latest()->get();

        return view(
            'lavishaloom-admin.deals.create',
            compact('products')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'image' => 'required|image'
        ]);

        $image = null;

        if($request->hasFile('image')){
            $image = $request->file('image')
                ->store('deals','public');
        }

        Deal::create([
            'product_id' => $request->product_id,
            'title' => $request->title,
            'image' => $image,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()
            ->route('lavishaloom_admin.deals.index')
            ->with('success','Deal created');
    }
}