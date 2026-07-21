<?php

namespace App\Http\Controllers;

use Darryldecode\Cart\Facades\CartFacade as Cart;
use App\Models\Product;
use Illuminate\Http\Request;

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
