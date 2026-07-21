@extends('layouts.customers')

@section('title', 'Checkout')

@section('content')
    @php
        /**
         * NOTE ON DATA:
         * OrderController@checkout() currently returns view('checkout.index') with no
         * compact() data. This view assumes cart contents are available via the
         * Darryldecode Cart facade directly (Cart::getContent()), the same way
         * customers/cart/index.blade.php reads the cart. If that assumption is wrong,
         * swap the two Cart::getContent() calls below for a passed-in $cartItems variable.
         *
         * ROUTE NAMES ASSUMED (no web.php seen yet — confirm before relying on these):
         *   route('cart.index')          — back to cart
         *   route('checkout.store')      — POST target for placing the order (OrderController@store)
         *   route('customer.products.index') — "continue shopping" link on empty state
         */
        $cartItems = \Darryldecode\Cart\Facades\CartFacade::getContent();
        $subtotal = \Darryldecode\Cart\Facades\CartFacade::getSubTotal();
        $shipping = $cartItems->count() > 0 ? 350 : 0; // flat-rate placeholder, confirm real logic
        $total = $subtotal + $shipping;
    @endphp

    <div class="bg-[var(--fe-cloud)] min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">

            {{-- Step indicator — a real 3-step sequence, so numbering earns its place --}}
            <ol class="flex items-center justify-center gap-3 sm:gap-6 mb-10 font-heading text-sm">
                <li class="flex items-center gap-2 text-[var(--fe-ink)]/50">
                    <span
                        class="w-6 h-6 rounded-full bg-[var(--fe-emerald)] text-white flex items-center justify-center text-xs font-bold">1</span>
                    Cart
                </li>
                <li class="w-8 h-px bg-[var(--fe-line)]"></li>
                <li class="flex items-center gap-2 text-[var(--fe-ink)]">
                    <span
                        class="w-6 h-6 rounded-full bg-[var(--fe-ink)] text-white flex items-center justify-center text-xs font-bold">2</span>
                    Checkout
                </li>
                <li class="w-8 h-px bg-[var(--fe-line)]"></li>
                <li class="flex items-center gap-2 text-[var(--fe-ink)]/50">
                    <span
                        class="w-6 h-6 rounded-full bg-[var(--fe-line)] text-[var(--fe-ink)]/50 flex items-center justify-center text-xs font-bold">3</span>
                    Confirmation
                </li>
            </ol>

            <h1 class="font-display text-4xl sm:text-5xl text-[var(--fe-ink)] mb-8 tracking-wide">CHECKOUT</h1>

            @if ($cartItems->count() === 0)
                {{-- Empty state: an invitation to act, not just a dead end --}}
                <div class="bg-white border rounded-xl p-12 text-center" style="border-color: var(--fe-line);">
                    <p class="font-heading text-xl text-[var(--fe-ink)] mb-2">Your cart is empty</p>
                    <p class="text-[var(--fe-ink)]/60 mb-6">Add something to your bag before checking out.</p>
                    <a href="{{ route('products.index') }}"
                        class="inline-block font-heading text-sm px-6 py-3 rounded-lg text-white bg-[var(--fe-emerald)] hover:bg-[var(--fe-emerald-dk)] transition">
                        Browse products
                    </a>
                </div>
            @else
                <form method="POST" action="{{ route('checkout.store') }}" x-data="{ payment: 'cod' }"
                    class="grid lg:grid-cols-3 gap-8">
                    @csrf

                    {{-- Left: shipping + payment --}}
                    <div class="lg:col-span-2 space-y-6">

                        {{-- Shipping details --}}
                        {{-- Shipping details --}}
                        <section class="bg-white border rounded-xl p-6" style="border-color: var(--fe-line);">
                            <h2 class="font-heading text-lg text-[var(--fe-ink)] mb-5">
                                Shipping details
                            </h2>

                            <div class="grid sm:grid-cols-2 gap-4">

                                {{-- Full Name --}}
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-medium text-[var(--fe-ink)]/70 mb-1">
                                        Full name
                                    </label>

                                    <input type="text" name="full_name"
                                        value="{{ old('full_name', auth()->user()->name) }}"
                                        class="w-full rounded-lg border px-3 py-2 text-sm focus:ring-2 focus:ring-[var(--fe-emerald)] focus:outline-none @error('full_name') border-red-500 @enderror">

                                    @error('full_name')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div>
                                    <label class="block text-sm font-medium text-[var(--fe-ink)]/70 mb-1">
                                        Email
                                    </label>

                                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                                        class="w-full rounded-lg border px-3 py-2 text-sm focus:ring-2 focus:ring-[var(--fe-emerald)] focus:outline-none @error('email') border-red-500 @enderror">

                                    @error('email')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Phone --}}
                                <div>
                                    <label class="block text-sm font-medium text-[var(--fe-ink)]/70 mb-1">
                                        Phone
                                    </label>

                                    <input type="text" name="phone" value="{{ old('phone') }}"
                                        class="w-full rounded-lg border px-3 py-2 text-sm focus:ring-2 focus:ring-[var(--fe-emerald)] focus:outline-none @error('phone') border-red-500 @enderror">

                                    @error('phone')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Address --}}
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-medium text-[var(--fe-ink)]/70 mb-1">
                                        Street Address
                                    </label>

                                    <textarea name="shipping_address" rows="3"
                                        class="w-full rounded-lg border px-3 py-2 text-sm focus:ring-2 focus:ring-[var(--fe-emerald)] focus:outline-none @error('shipping_address') border-red-500 @enderror">{{ old('shipping_address') }}</textarea>

                                    @error('shipping_address')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- City --}}
                                <div>
                                    <label class="block text-sm font-medium text-[var(--fe-ink)]/70 mb-1">
                                        City
                                    </label>

                                    <input type="text" name="city" value="{{ old('city') }}"
                                        class="w-full rounded-lg border px-3 py-2 text-sm focus:ring-2 focus:ring-[var(--fe-emerald)] focus:outline-none @error('city') border-red-500 @enderror">

                                    @error('city')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Postal Code --}}
                                <div>
                                    <label class="block text-sm font-medium text-[var(--fe-ink)]/70 mb-1">
                                        Postal Code
                                    </label>

                                    <input type="text" name="postal_code" value="{{ old('postal_code') }}"
                                        class="w-full rounded-lg border px-3 py-2 text-sm focus:ring-2 focus:ring-[var(--fe-emerald)] focus:outline-none @error('postal_code') border-red-500 @enderror">

                                    @error('postal_code')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </section>

                        {{-- Payment method --}}
                        <section class="bg-white border rounded-xl p-6" style="border-color: var(--fe-line);">
                            <h2 class="font-heading text-lg text-[var(--fe-ink)] mb-5">Payment method</h2>

                            <div class="space-y-3">
                                <label class="flex items-center gap-3 border rounded-lg px-4 py-3 cursor-pointer">
                                    <input type="radio" name="payment_method" value="Cash on Delivery" x-model="payment">
                                    <span>Cash on Delivery</span>
                                </label>

                                <label class="flex items-center gap-3 border rounded-lg px-4 py-3 cursor-pointer">
                                    <input type="radio" name="payment_method" value="Card" x-model="payment">
                                    <span>Debit / Credit Card</span>
                                </label>
                            </div>

                            <div x-show="payment === 'card'" x-cloak class="grid sm:grid-cols-2 gap-4 mt-5">
                                <div class="sm:col-span-2">
                                    <label for="card_number"
                                        class="block text-sm font-medium text-[var(--fe-ink)]/70 mb-1">Card number</label>
                                    <input type="text" id="card_number" name="card_number"
                                        placeholder="0000 0000 0000 0000"
                                        class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--fe-emerald)]"
                                        style="border-color: var(--fe-line);">
                                </div>
                                <div>
                                    <label for="card_expiry"
                                        class="block text-sm font-medium text-[var(--fe-ink)]/70 mb-1">Expiry</label>
                                    <input type="text" id="card_expiry" name="card_expiry" placeholder="MM/YY"
                                        class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--fe-emerald)]"
                                        style="border-color: var(--fe-line);">
                                </div>
                                <div>
                                    <label for="card_cvc"
                                        class="block text-sm font-medium text-[var(--fe-ink)]/70 mb-1">CVC</label>
                                    <input type="text" id="card_cvc" name="card_cvc" placeholder="123"
                                        class="w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--fe-emerald)]"
                                        style="border-color: var(--fe-line);">
                                </div>
                                <p class="sm:col-span-2 text-xs text-[var(--fe-ink)]/50">Card processing isn't wired up yet
                                    — this is UI scaffolding only.</p>
                            </div>
                        </section>

                        <a href="{{ route('cart.index') }}"
                            class="inline-flex items-center gap-1 text-sm font-medium text-[var(--fe-ink)]/60 hover:text-[var(--fe-ink)]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7" />
                            </svg>
                            Back to cart
                        </a>
                    </div>

                    {{-- Right: order summary --}}
                    <aside class="lg:col-span-1">
                        <div class="bg-white border rounded-xl overflow-hidden sticky top-6"
                            style="border-color: var(--fe-line);">
                            {{-- speed-cut accent, used once, at this one section transition --}}
                            <div class="h-2 w-full"
                                style="background: linear-gradient(90deg, var(--fe-emerald) 0%, var(--fe-blue) 100%); clip-path: polygon(0 0, 100% 0, 96% 100%, 0% 100%);">
                            </div>

                            <div class="p-6">
                                <h2 class="font-heading text-lg text-[var(--fe-ink)] mb-5">Order summary</h2>

                                <ul class="space-y-4 mb-5 max-h-72 overflow-y-auto pr-1">
                                    @foreach ($cartItems as $item)
                                        <li class="flex items-center gap-3">
                                            @if (!empty($item->attributes['image']))
                                                <img src="{{ asset('storage/' . $item->attributes['image']) }}"
                                                    alt="{{ $item->name }}"
                                                    class="w-12 h-12 rounded-md object-cover border"
                                                    style="border-color: var(--fe-line);">
                                            @else
                                                <div class="w-12 h-12 rounded-md flex items-center justify-center"
                                                    style="background: var(--fe-cloud);">
                                                    <svg class="w-5 h-5 text-[var(--fe-ink)]/30" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                            @endif
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-[var(--fe-ink)] truncate">
                                                    {{ $item->name }}</p>
                                                <p class="text-xs text-[var(--fe-ink)]/50">Qty {{ $item->quantity }}</p>
                                            </div>
                                            <span class="text-sm font-heading text-[var(--fe-ink)]">Rs
                                                {{ number_format($item->price * $item->quantity, 0) }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                <div class="space-y-2 pt-4 border-t text-sm" style="border-color: var(--fe-line);">
                                    <div class="flex justify-between text-[var(--fe-ink)]/70">
                                        <span>Subtotal</span>
                                        <span>Rs {{ number_format($subtotal, 0) }}</span>
                                    </div>
                                    <div class="flex justify-between text-[var(--fe-ink)]/70">
                                        <span>Shipping</span>
                                        <span>Rs {{ number_format($shipping, 0) }}</span>
                                    </div>
                                    <div class="flex justify-between font-heading text-base text-[var(--fe-ink)] pt-2 border-t"
                                        style="border-color: var(--fe-line);">
                                        <span>Total</span>
                                        <span>Rs {{ number_format($total, 0) }}</span>
                                    </div>
                                </div>

                                <button type="submit"
                                    class="w-full mt-6 font-heading text-sm px-6 py-3 rounded-lg text-white bg-[var(--fe-emerald)] hover:bg-[var(--fe-emerald-dk)] transition">
                                    Place order
                                </button>
                            </div>
                        </div>
                    </aside>
                </form>
            @endif
        </div>
    </div>
@endsection
