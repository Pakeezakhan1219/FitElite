<?php

namespace App\Http\Controllers;

use Darryldecode\Cart\Facades\CartFacade as Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\ProductInteraction;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::getContent();
        $total = Cart::getTotal();

        return view('cart.index', compact('cartItems', 'total'));
    }


    public function add(Product $product)
    {
        Cart::add([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
            'attributes' => [
                'image' => $product->image,
            ],
        ]);

        // Record cart interaction only for logged-in customers
    if (Auth::check()) {
        ProductInteraction::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'interaction_type' => 'cart',
        ]);
    }

        return redirect()->route('cart.index')
            ->with('success', 'Product added to cart successfully.');
    }


    public function update(Request $request, int $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        Cart::update($id, [
            'quantity' => [
                'relative' => false,
                'value' => $request->quantity,
            ],
        ]);

        return redirect()->route('cart.index')
            ->with('success', 'Cart updated successfully.');
    }

    public function remove(int $id)
    {
        Cart::remove($id);

        return redirect()->route('cart.index')
            ->with('success', 'Product removed from cart.');
    }


    public function clear()
    {
        Cart::clear();

        return redirect()->route('cart.index')
            ->with('success', 'Cart cleared successfully.');
    }
}
