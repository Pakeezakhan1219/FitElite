<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlacedMail;
use App\Models\ProductInteraction;
use App\Services\RecommendationService;

class OrderController extends Controller
{
    // Display customer's orders
    public function index()
    {  $recommendedProducts = app(RecommendationService::class)
    ->getRecommendations(Auth::id(), 10)
    ->take(4)
    ->values();

        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('orders.index', compact('orders' , 'recommendedProducts'));
    }

    // Show checkout page
    public function checkout()
    {
        return view('customers.checkout.index');
    }

    // Place a new order
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'payment_method' => 'required|string',
        ]);

        $cartItems = Cart::getContent();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        DB::beginTransaction();

        try {

            // Calculate subtotal manually
            $subtotal = 0;

            foreach ($cartItems as $item) {
                $subtotal += $item->price * $item->quantity;
            }

            $shipping = 350;
            $total = $subtotal + $shipping;

            // Create ONE order
            $order = Order::create([
                'user_id' => Auth::id(),

                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,

                'shipping_address' => $request->shipping_address,
                'city' => $request->city,
                'postal_code' => $request->postal_code,

                'total_amount' => $total,

                'status' => 'Pending',
                'payment_method' => $request->payment_method,
                'payment_status' => 'Pending',
            ]);

            // Save every product in the order
            foreach ($cartItems as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'subtotal' => $item->price * $item->quantity,
                ]);
                // Record purchase interaction
                ProductInteraction::create([
                    'user_id' => Auth::id(),
                    'product_id' => $item->id,
                    'interaction_type' => 'purchase',
                ]);
            }

            // Load products for the email
            $order->load('items.product');

            // Send confirmation email
            Mail::to($order->email)->send(new OrderPlacedMail($order));

            Cart::clear();

            DB::commit();

            return redirect()->route('checkout.success')
                ->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }

    // Show a single order
    public function show(Order $order)
    {
        if ($order->user_id != Auth::id()) {
            abort(403);
        }
        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    // Order success page
    public function success()
    {
        return view('customers.checkout.success');
    }
}
