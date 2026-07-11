<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;


class OrderController extends Controller
{
     // Display all orders
    public function index()
    {
        $orders = Order::with('user')->latest()->get();
         return view('admin.orders.index', compact('orders'));
    }

    // Show a specific order
    public function show(Order $order)
    {
        return view('admin.orders.show' , compact('order'));
    }

    // Update order status
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status'  => 'required|in:Pending,Processing,Shipped,Delivered,Cancelled',
        ]);

        $order->update([
            'status'=>$request->status,
        ]);
         return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order status updated successfully.');
    }
}
