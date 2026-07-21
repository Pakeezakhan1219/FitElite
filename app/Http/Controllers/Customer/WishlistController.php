<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;


class WishlistController extends Controller
{
    public function index()
    {

        $wishlistItems = Product::whereHas('wishlists', function ($query) {
            $query->where('user_id', Auth::id());
        })->with('category')->latest()->get();
        return view('customers.wishlist.index', compact('wishlistItems'));
    }

    public function store(Product $product)
    {
        Wishlist::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);
        return back()->with('success', 'Product added to wishlist.');
    }

    public function destroy(Product $product)
    {
        wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->delete();
        return back()->with('success', 'Product removed from wishlist.');
    }
}
