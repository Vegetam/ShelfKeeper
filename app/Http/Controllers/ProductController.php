<?php

namespace App\Http\Controllers;

use App\Http\Requests\BulkUpdateProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    /**
     * The current user's categories, for the category pickers.
     */
    private function categoryOptions()
    {
        return CategoryResource::collection(auth()->user()->categories()->orderBy('name')->get());
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = auth()->user()
            ->products()
            ->with('category')
            ->where(function ($query) {
                if ($search = request()->search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhereHas('category', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        });
                }
            })
            ->when(!request()->query('sort_by'), function ($query) {
                $query->latest();
            })
            ->when(in_array(ltrim(request()->query('sort_by'), '-'), ['name', 'price', 'weight']), function ($query) {
                $sortBy = request()->query('sort_by');
                $field = ltrim($sortBy, '-');
                $direction = substr($sortBy, 0, 1) === '-' ? 'desc' : 'asc';
                $query->orderBy($field, $direction);
            })
            ->paginate(10)
            ->withQueryString();

        return inertia('Product/Index', [
            'products' => ProductResource::collection($products),
            'categories' => $this->categoryOptions(),
            'query' => (object) request()->query()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Product/Create', [
            'categories' => $this->categoryOptions()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $request->user()->products()->create($request->validated());

        return redirect()
            ->route('products.index')
            ->with('message', 'Product has been created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        Gate::authorize('view', $product);

        return inertia('Product/Show', [
            'product' => ProductResource::make($product)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        Gate::authorize('update', $product);

        return inertia('Product/Edit', [
            'categories' => $this->categoryOptions(),
            'product' => ProductResource::make($product)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        // Ownership is checked in UpdateProductRequest::authorize().
        $product->update($request->validated());

        return redirect()
            ->route('products.index')
            ->with('message', 'Product has been updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        Gate::authorize('delete', $product);

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('message', 'Product has been deleted successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function bulkDestroy(Request $request, string $ids)
    {
        $request->user()
            ->products()
            ->whereIn('id', explode(',', $ids))
            ->delete();

        return redirect()
            ->route('products.index')
            ->with('message', 'Selected products deleted successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function bulkUpdate(BulkUpdateProductRequest $request)
    {
        $request->user()
            ->products()
            ->whereIn('id', $request->product_ids)
            ->update([
                'category_id' => $request->category_id
            ]);

        return redirect()
            ->route('products.index')
            ->with('message', 'Selected products updated successfully.');
    }
}
