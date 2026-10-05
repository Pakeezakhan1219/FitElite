<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use Illuminate\Support\Facades\Session as LaravelSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlacedMail;
use App\Models\ProductInteraction;




use Illuminate\Http\Request;

class StripeController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
        ]);

        LaravelSession::put('checkout_data', [
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'shipping_address' => $request->shipping_address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
        ]);



        // Set Stripe Secret Key
        Stripe::setApiKey(config('services.stripe.secret'));

        $cartItems = Cart::getContent();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $lineItems = [];

        foreach ($cartItems as $item) {

            $lineItems[] = [
                'price_data' => [
                    'currency' => 'pkr',
                    'product_data' => [
                        'name' => $item->name,
                    ],
                    'unit_amount' => (int) ($item->price * 100),
                ],
                'quantity' => $item->quantity,
            ];
        }

        // Shipping charge
        $lineItems[] = [
            'price_data' => [
                'currency' => 'pkr',
                'product_data' => [
                    'name' => 'Shipping',
                ],
                'unit_amount' => 35000, // Rs.350 × 100
            ],
            'quantity' => 1,
        ];

        $session = Session::create([
            'payment_method_types' => ['card'],

            'line_items' => $lineItems,

            'mode' => 'payment',

            'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',

            'cancel_url' => route('stripe.cancel'),
        ]);

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $sessionId = $request->input('session_id');

        if (!$sessionId) {
            return redirect()->route('checkout.index')
                ->with('error', 'Invalid payment session.');
        }

        try {

            $stripeSession = Session::retrieve($sessionId);

            if ($stripeSession->payment_status !== 'paid') {
                return redirect()->route('checkout.index')
                    ->with('error', 'Payment was not successful.');
            }

            $checkoutData = LaravelSession::get('checkout_data');


            if (!$checkoutData) {
                return redirect()->route('checkout.index')
                    ->with('error', 'Checkout session expired.');
            }

            $cartItems = Cart::getContent();

            if ($cartItems->isEmpty()) {
                return redirect()->route('cart.index')
                    ->with('error', 'Your cart is empty.');
            }

            DB::beginTransaction();

            $subtotal = 0;

            foreach ($cartItems as $item) {
                $subtotal += $item->price * $item->quantity;
            }

            $shipping = 350;

            $total = $subtotal + $shipping;

            $order = Order::create([
                'user_id' => Auth::id(),

                'full_name' => $checkoutData['full_name'],
                'email' => $checkoutData['email'],
                'phone' => $checkoutData['phone'],

                'shipping_address' => $checkoutData['shipping_address'],
                'city' => $checkoutData['city'],
                'postal_code' => $checkoutData['postal_code'],

                'total_amount' => $total,

                'status' => 'Pending',

                'payment_method' => 'Stripe',

                'payment_status' => 'Paid',

                'transaction_id' => $stripeSession->payment_intent,
            ]);

            foreach ($cartItems as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'subtotal' => $item->price * $item->quantity,
                ]);

                // Record successful purchase for recommendation system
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

            LaravelSession::forget('checkout_data');

            DB::commit();

            return redirect()->route('checkout.success')
                ->with('success', 'Payment Successful!');
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->route('checkout.index')
                ->with('error', $e->getMessage());
        }
    }

    public function cancel()
    {
        return redirect()->route('checkout.index')
            ->with('error', 'Payment Cancelled.');
    }
}
