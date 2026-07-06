<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Deal;
use Illuminate\Http\Request;
use App\Models\Review;

class ProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HOME / ALL PRODUCTS
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $query = Product::where('status', 1)
            ->where('stock_quantity', '>', 0);

        $this->applyFilters($query, $request);

        $products = $query->latest()->paginate(12);

        /*
        |--------------------------------------------------------------------------
        | AJAX RESPONSE
        |--------------------------------------------------------------------------
        */
        if ($request->ajax()) {

            return view(
                'frontend.products.partials.product-grid',
                compact('products')
            )->render();
        }

        /*
        |--------------------------------------------------------------------------
        | RECENTLY VIEWED + SIMILAR PRODUCTS
        |--------------------------------------------------------------------------
        */
        $recentlyViewed = collect();
        $similarProducts = collect();
        $recentlyViewedIds = session('recently_viewed_products', []);

        if (!empty($recentlyViewedIds)) {
            $recentlyViewed = Product::whereIn('id', $recentlyViewedIds)
                ->where('status', 1)
                ->where('stock_quantity', '>', 0)
                ->get()
                ->sortBy(function ($product) use ($recentlyViewedIds) {
                    return array_search($product->id, $recentlyViewedIds, true);
                })
                ->values();

            $lastViewedProduct = Product::find($recentlyViewedIds[0]);

            if ($lastViewedProduct) {
                $similarProducts = Product::where('status', 1)
                    ->where('stock_quantity', '>', 0)
                    ->where('category_id', $lastViewedProduct->category_id)
                    ->where('id', '!=', $lastViewedProduct->id)
                    ->latest()
                    ->take(6)
                    ->get();
            }
        }

        /*
        |--------------------------------------------------------------------------
        | HOME COUPON
        |--------------------------------------------------------------------------
        */
        $coupon = Coupon::where('is_active', true)
            ->where('show_on_home', true)
            ->latest()
            ->first();

        /*
        |--------------------------------------------------------------------------
        | DEAL OF THE DAY
        |--------------------------------------------------------------------------
        */
        $deal = Deal::where('status', 1)
            ->latest()
            ->first();

        $storeAverageRating = round(Review::avg('rating'), 1);

        $totalStoreReviews = Review::count();

        return view('frontend.products.index', compact(
            'products',
            'coupon',
            'deal',
            'storeAverageRating',
            'totalStoreReviews',
            'recentlyViewed',
            'similarProducts'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | SINGLE PRODUCT
    |--------------------------------------------------------------------------
    */
    public function show($slug)
    {
        $product = Product::with(['images', 'reviews.customer', 'category'])
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $this->rememberRecentlyViewed($product->id);

        return view('frontend.products.show', compact('product'));
    }

    /**
     * Store recently viewed product ids in session.
     */
    private function rememberRecentlyViewed($productId)
    {
        $recentlyViewed = session('recently_viewed_products', []);

        $recentlyViewed = array_values(array_filter($recentlyViewed, function ($id) use ($productId) {
            return $id !== $productId;
        }));

        array_unshift($recentlyViewed, $productId);

        session(['recently_viewed_products' => array_slice($recentlyViewed, 0, 8)]);
    }

    /*
    |--------------------------------------------------------------------------
    | CATEGORY PRODUCTS
    |--------------------------------------------------------------------------
    */
    public function categoryProducts(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $query = Product::where('status', 1)
            ->where('stock_quantity', '>', 0);

        if (is_null($category->parent_id)) {

            $childIds = $category->activeChildren()
                ->pluck('id')
                ->toArray();

            $query->where(function ($q) use ($category, $childIds) {

                $q->where('category_id', $category->id);

                if (!empty($childIds)) {

                    $q->orWhereIn('category_id', $childIds);
                }
            });

        } else {

            $query->where('category_id', $category->id);
        }

        $this->applyFilters($query, $request);

        $products = $query->latest()->paginate(12);

        if ($request->ajax()) {

            return view(
                'frontend.products.partials.product-grid',
                compact('products')
            )->render();
        }

        return view(
            'frontend.products.index',
            compact('products', 'category')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | APPLY FILTERS
    |--------------------------------------------------------------------------
    */
    private function applyFilters($query, $request)
    {
        if ($request->filled('min_price')) {

            $query->where('final_price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {

            $query->where('final_price', '<=', $request->max_price);
        }

        if ($request->has('color') && is_array($request->color)) {

            $query->whereIn('color', $request->color);
        }

        if ($request->filled('discount')) {

            [$min, $max] = explode('-', $request->discount);

            $query->whereRaw("
                (
                    CASE
                        WHEN online_price > 0
                        THEN ROUND(((online_price - final_price) / online_price) * 100)
                        ELSE 0
                    END
                ) BETWEEN ? AND ?
            ", [$min, $max]);
        }

        if ($request->sort === 'low') {

            $query->orderBy('final_price', 'asc');
        }

        if ($request->sort === 'high') {

            $query->orderBy('final_price', 'desc');
        }
    }
}