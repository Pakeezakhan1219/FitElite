<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
     // Display customer's orders
    public function index()
    {
        $orders = Order::where('user_id',Auth::id())->latest()->get();
        return view('orders.index' , compact('orders'));

    }

    // Show checkout page
    public function checkout()
    {
        return view('checkout.index');
    }

    // Place a new order
    public function store(Request $request)
    {
        //
    }

    // Show a single order
    public function show(Order $order)
    {
        if($order->user_id != Auth::id()){
            abort(403);
        }
        $order->load('items.products');

        return view('orders.show', compact('order'));
    }

    // Order success page
    public function success()
    {
         return view('checkout.success');
    }
}
