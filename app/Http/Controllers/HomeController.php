<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;


class HomeController extends Controller
{
    public function index()
    {
        $products = Product::latest()->take(4)->get();

        $categories = Category::withCount('products')
            ->latest()
            ->take(4)
            ->get();


        return view('home', compact('products', 'categories'));
    }
}
