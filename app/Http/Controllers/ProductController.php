<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\ProductInteraction;
use Illuminate\Support\Facades\Auth;
use App\Services\RecommendationService;


class ProductController extends Controller
{
   public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $query = Product::with(['category', 'reviews']);
        $category = $request->integer('category');
        $search = $request->query('search');
        $sort = $request->query('sort');

        if ($category > 0) {
            $query->where('category_id', $category);
        }

        if (is_string($search) && trim($search) !== '') {
            $term = '%' . trim($search) . '%';

            $query->where(function ($products) use ($term) {
                $products->whereLike('name', $term)->orWhereLike('description', $term);
            });
        }

        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name_asc' => $query->orderBy('name'),
            default => $query->latest(),
        };

        $products = $query->orderByDesc('id')->paginate(10)->withQueryString();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }

public function show(Product $product)
{
    $product->load(['category', 'reviews.user']);

    // Record product view for logged-in customers
    if (Auth::check()) {
        ProductInteraction::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'interaction_type' => 'view',
        ]);
    }

    // Get ML recommendations for the logged-in user
    $recommendedProducts = collect();

    if (Auth::check()) {
        $recommendedProducts = app(RecommendationService::class)
            ->getRecommendations(Auth::id(), 6)
            ->reject(fn ($item) => $item->id == $product->id)
            ->take(4)
            ->values();
    }

    // Keep category-based products available if needed elsewhere
    $relatedProducts = Product::where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->take(4)
        ->get();

    return view('products.show', compact(
        'product',
        'relatedProducts',
        'recommendedProducts'
    ));
}

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
