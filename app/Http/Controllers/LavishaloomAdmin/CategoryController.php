<?php

namespace App\Http\Controllers\LavishaloomAdmin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $categories = Category::withCount('products')
            ->with('parent')
            ->when($request->search, fn($q) => $q->search($request->search))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('lavishaloom_admin.categories.index', compact('categories'));
    }

    /*
    |--------------------------------------------------------------------------
    | TRASH
    |--------------------------------------------------------------------------
    */
    public function trash(Request $request)
    {
        $categories = Category::onlyTrashed()
            ->withCount('products')
            ->with('parent')
            ->when($request->search, fn($q) => $q->search($request->search))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('lavishaloom_admin.categories.trash', compact('categories'));
    }

    /*
    |--------------------------------------------------------------------------
    | TOGGLE STATUS
    |--------------------------------------------------------------------------
    */
    public function toggleStatus(Category $category)
    {
        if (method_exists($category, 'toggleStatus')) {
            $category->toggleStatus();
        }

        return response()->json([
            'success' => true,
            'status'  => $category->status ?? 0
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | BULK DELETE
    |--------------------------------------------------------------------------
    */
    public function bulkDelete(Request $request)
    {
        if (!$request->filled('ids')) {
            return back()->with('error', 'No Categories Selected');
        }

        Category::whereIn('id', $request->ids)->each(function ($category) {
            $category->delete();
        });

        return back()->with('success', 'Selected Categories Deleted');
    }

    /*
    |--------------------------------------------------------------------------
    | BULK RESTORE
    |--------------------------------------------------------------------------
    */
    public function bulkRestore(Request $request)
    {
        if (!$request->filled('ids')) {
            return back()->with('error', 'No Categories Selected');
        }

        Category::onlyTrashed()
            ->whereIn('id', $request->ids)
            ->restore();

        return back()->with('success', 'Selected Categories Restored');
    }

    /*
    |--------------------------------------------------------------------------
    | RESTORE
    |--------------------------------------------------------------------------
    */
    public function restore($id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();

        return back()->with('success', 'Category Restored Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | FORCE DELETE
    |--------------------------------------------------------------------------
    */
    public function forceDelete($id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);

        if (!empty($category->image)) {
            Storage::disk('public')->delete($category->image);
        }

        $category->forceDelete();

        return back()->with('success', 'Category Permanently Deleted');
    }

    /*
    |--------------------------------------------------------------------------
    | ANALYTICS
    |--------------------------------------------------------------------------
    */
    public function analytics()
    {
        return response()->json([
            'total'    => Category::count(),
            'active'   => Category::where('status', 1)->count(),
            'inactive' => Category::where('status', 0)->count(),
            'deleted'  => Category::onlyTrashed()->count(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $parents = Category::whereNull('parent_id')
            ->latest()
            ->get();

        return view('lavishaloom_admin.categories.create', compact('parents'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255|unique:categories,name',
            'hsn_code'       => 'nullable|string|max:20',
            'gst_percentage' => 'required|numeric|min:0|max:100',
            'status'         => 'required|boolean',
            'description'    => 'nullable|string',
            'parent_id'      => 'nullable|exists:categories,id',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'name',
            'hsn_code',
            'gst_percentage',
            'description',
            'status',
            'parent_id'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        Category::create($data);

        return redirect()
            ->route('lavishaloom_admin.categories.index')
            ->with('success', 'Category Created Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */
    public function edit(Category $category)
    {
        $parents = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->latest()
            ->get();

        return view('lavishaloom_admin.categories.edit', compact('category', 'parents'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'           => 'required|string|max:255|unique:categories,name,' . $category->id,
            'hsn_code'       => 'nullable|string|max:20',
            'gst_percentage' => 'required|numeric|min:0|max:100',
            'status'         => 'required|boolean',
            'description'    => 'nullable|string',
            'parent_id'      => 'nullable|exists:categories,id|not_in:' . $category->id,
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'name',
            'hsn_code',
            'gst_percentage',
            'description',
            'status',
            'parent_id'
        ]);

        if ($request->hasFile('image')) {

            if (!empty($category->image)) {
                Storage::disk('public')->delete($category->image);
            }

            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()
            ->route('lavishaloom_admin.categories.index')
            ->with('success', 'Category Updated Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */
    public function destroy(Category $category)
    {
        $category->delete();

        return back()->with('success', 'Category Deleted Successfully');
    }
}