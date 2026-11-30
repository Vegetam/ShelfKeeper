<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        return inertia('Category/Index', [
            'categories' => CategoryResource::collection(
                $request->user()->categories()->withCount('products')->orderBy('name')->get()
            ),
        ]);
    }

    public function store(CategoryRequest $request)
    {
        $request->user()->categories()->create($request->validated());

        return to_route('categories.index')
            ->with('message', 'Category has been created successfully.');
    }

    public function update(CategoryRequest $request, Category $category)
    {
        // Ownership is checked in CategoryRequest::authorize().
        $category->update($request->validated());

        return to_route('categories.index')
            ->with('message', 'Category has been renamed successfully.');
    }

    public function destroy(Category $category)
    {
        Gate::authorize('delete', $category);

        // Products must be moved or deleted first, so nothing is lost by accident.
        if ($count = $category->products()->count()) {
            return back()->with([
                'message' => "\"{$category->name}\" still has {$count} ".Str::plural('product', $count).'. Move or delete them first.',
                'toast_type' => 'error',
            ]);
        }

        $category->delete();

        return to_route('categories.index')
            ->with('message', 'Category has been deleted successfully.');
    }
}
