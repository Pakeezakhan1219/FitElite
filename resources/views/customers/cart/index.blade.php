@php
use Darryldecode\Cart\Facades\CartFacade as Cart;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="max-w-7xl mx-auto py-10 px-4">

    <h1 class="text-3xl font-bold mb-8 text-gray-800">
        Shopping Cart
    </h1>

    @if(session('success'))
        <div class="mb-6 rounded-lg bg-green-100 border border-green-300 text-green-700 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    @if($cartItems->isEmpty())

        <div class="bg-white rounded-xl shadow p-10 text-center">

            <h2 class="text-2xl font-semibold text-gray-700">
                Your cart is empty 🛒
            </h2>

            <p class="text-gray-500 mt-2">
                Add some products to get started.
            </p>

        </div>

    @else

        <div class="overflow-x-auto bg-white rounded-xl shadow">

            <table class="min-w-full">

                <thead class="bg-gray-800 text-white">

                <tr>
                    <th class="px-6 py-4 text-left">Image</th>
                    <th class="px-6 py-4 text-left">Product</th>
                    <th class="px-6 py-4 text-left">Price</th>
                    <th class="px-6 py-4 text-left">Quantity</th>
                    <th class="px-6 py-4 text-left">Subtotal</th>
                    <th class="px-6 py-4 text-center">Action</th>
                </tr>

                </thead>

                <tbody>

                @foreach($cartItems as $item)

                    <tr class="border-b">

                        <td class="px-6 py-4">

                            <img
                                src="{{ asset('storage/'.$item->attributes->image) }}"
                                class="w-20 h-20 rounded object-cover">

                        </td>

                        <td class="px-6 py-4 font-medium">
                            {{ $item->name }}
                        </td>

                        <td class="px-6 py-4">
                            Rs. {{ number_format($item->price,2) }}
                        </td>

                        <td class="px-6 py-4">

                            <form
                                action="{{ route('cart.update',$item->id) }}"
                                method="POST"
                                class="flex items-center gap-2">

                                @csrf
                                @method('PATCH')

                                <input
                                    type="number"
                                    name="quantity"
                                    value="{{ $item->quantity }}"
                                    min="1"
                                    class="w-20 border rounded px-2 py-1">

                                <button
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">

                                    Update

                                </button>

                            </form>

                        </td>

                        <td class="px-6 py-4 font-semibold">
                            Rs. {{ number_format($item->price * $item->quantity,2) }}
                        </td>

                        <td class="px-6 py-4 text-center">

                            <form
                                action="{{ route('cart.remove',$item->id) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">

                                    Remove

                                </button>

                            </form>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

        <div class="flex justify-between items-center mt-8">

            <h2 class="text-2xl font-bold">
                Total: Rs. {{ number_format($total,2) }}
            </h2>

            <form
                action="{{ route('cart.clear') }}"
                method="POST">

                @csrf
                @method('DELETE')

                <button
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg">

                    Clear Cart

                </button>

            </form>

        </div>

    @endif

    <div class="bg-white shadow rounded-xl p-6 w-80 ml-auto mt-8">

    <h2 class="text-xl font-bold mb-4">
        Cart Summary
    </h2>

    <div class="flex justify-between mb-3">
        <span>Total Items</span>
        <span>{{ Cart::getTotalQuantity() }}</span>
    </div>

    <div class="flex justify-between text-lg font-bold">
        <span>Total</span>
        <span>Rs. {{ number_format($total,2) }}</span>
    </div>

</div>
    <a
    href="#"
    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">

    Proceed to Checkout →

</a>
    <a
    href="{{ route('products.index') }}"
    class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg">

    ← Continue Shopping

</a>

</div>

</body>
</html>