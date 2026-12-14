<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProductManagementController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Products/Index', [
            'categories' => Category::orderBy('sort_order')->get(),
            'products' => Product::with(['category', 'options'])
                ->orderBy('category_id')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'base_price' => ['required', 'numeric', 'min:1', 'max:10000'],
            'image_path' => ['nullable', 'url', 'max:500'],
        ]);

        Product::create([
            ...$validated,
            'slug' => Str::slug($validated['name']) . '-' . strtolower(Str::random(4)),
            'is_available' => true,
        ]);

        return back();
    }

    public function toggleAvailability(Product $product): RedirectResponse
    {
        $product->update([
            'is_available' => ! $product->is_available,
        ]);

        return back();
    }
}