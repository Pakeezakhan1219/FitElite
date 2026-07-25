<?php

namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Darryldecode\Cart\Facades\CartFacade as Cart;


use Illuminate\Http\Request;

class StripeController extends Controller
{
     public function checkout(Request $request)
    {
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
        return redirect()->route('checkout.success')
            ->with('success', 'Payment Successful!');
    }

    public function cancel()
    {
        return redirect()->route('checkout.index')
            ->with('error', 'Payment Cancelled.');
    }

}
