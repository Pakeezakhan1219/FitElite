<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;


class CategoryController extends Controller
{
    /**
     * Display all categories.
     */
    public function index(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Display products belonging to a category.
     */
    public function show(Category $category, Request $request): View
    {
        $products = Product::with('category')
            ->where('category_id', $category->id)
            ->latest()
            ->paginate(12);

        return view('categories.show', compact('category', 'products'));
    }
}
