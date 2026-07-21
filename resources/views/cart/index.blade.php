@extends('layouts.customers')

@section('title', 'Your Cart')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="flex items-center justify-between mb-8">
            <h1 class="font-heading text-2xl sm:text-3xl font-bold">Your Cart</h1>
            @if ($cartItems->count())
                <span class="text-sm text-[var(--fe-ink)]/50 font-heading">{{ $cartItems->count() }}
                    {{ Str::plural('item', $cartItems->count()) }}</span>
            @endif
        </div>

        @if ($cartItems->count())
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- ================= CART ITEMS ================= --}}
                <div
                    class="lg:col-span-2 bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm divide-y divide-[var(--fe-line)]">
                    @foreach ($cartItems as $item)
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-5 sm:p-6">

                            {{-- Image --}}
                            <img src="{{ $item->attributes->image ? asset('storage/' . $item->attributes->image) : asset('images/products/placeholder.jpg') }}"
                                alt="{{ $item->name }}"
                                class="w-full sm:w-24 h-40 sm:h-24 rounded-xl object-cover bg-[var(--fe-cloud)] shrink-0">

                            {{-- Name + price --}}
                            <div class="flex-1 min-w-0">
                                <p class="font-heading font-semibold">{{ $item->name }}</p>
                                <p class="text-sm text-[var(--fe-ink)]/50 mt-1">Rs. {{ number_format($item->price, 2) }}
                                    each</p>

                                {{-- Remove (mobile inline) --}}
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="sm:hidden mt-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-xs font-heading text-[var(--fe-red)] hover:underline">Remove</button>
                                </form>
                            </div>

                            {{-- Quantity stepper --}}
                            <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                class="flex items-center gap-2 shrink-0" x-data="{ qty: {{ $item->quantity }} }">
                                @csrf
                                @method('PUT')
                                <div class="flex items-center border border-[var(--fe-line)] rounded-xl overflow-hidden">
                                    <button type="button" @click="if (qty > 1) qty--"
                                        class="w-9 h-9 flex items-center justify-center text-[var(--fe-ink)]/50 hover:bg-[var(--fe-cloud)] transition">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" />
                                        </svg>
                                    </button>
                                    <input type="number" name="quantity" min="1" x-model="qty"
                                        class="w-12 h-9 text-center outline-none text-sm font-heading [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                    <button type="button" @click="qty++"
                                        class="w-9 h-9 flex items-center justify-center text-[var(--fe-ink)]/50 hover:bg-[var(--fe-cloud)] transition">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </button>
                                </div>
                                <button type="submit"
                                    class="text-xs font-heading text-[var(--fe-emerald-dk)] hover:underline whitespace-nowrap">Update</button>
                            </form>

                            {{-- Subtotal --}}
                            <p class="font-heading font-semibold w-24 text-right shrink-0 hidden sm:block">
                                Rs. {{ number_format($item->getPriceSum(), 2) }}
                            </p>

                            {{-- Remove (desktop) --}}
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST"
                                class="hidden sm:block shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="p-2 rounded-lg border border-[var(--fe-line)] text-[var(--fe-red)] hover:bg-red-50 transition"
                                    title="Remove item">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9.5 4h5a1 1 0 011 1v2h-7V5a1 1 0 011-1z" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach

                    {{-- Clear cart --}}
                    <div class="p-5 sm:p-6 flex justify-end">
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-sm font-heading text-[var(--fe-ink)]/50 hover:text-[var(--fe-red)] transition">Clear
                                cart</button>
                        </form>
                    </div>
                </div>

                {{-- ================= ORDER SUMMARY ================= --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6 sticky top-28">
                        <h2 class="font-heading font-semibold text-lg mb-5">Order Summary</h2>

                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-[var(--fe-ink)]/60">Subtotal</span>
                                <span class="font-medium">Rs. {{ number_format($total, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-[var(--fe-ink)]/60">Shipping</span>
                                <span class="font-medium text-[var(--fe-emerald-dk)]">Calculated at checkout</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-4 mt-4 border-t border-[var(--fe-line)]">
                            <span class="font-heading font-semibold">Total</span>
                            <span class="font-display text-3xl">Rs. {{ number_format($total, 2) }}</span>
                        </div>

                        <a href="{{ route('checkout.index') }}"
                            class="mt-6 flex items-center justify-center gap-2 w-full h-12 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
                            Proceed to Checkout
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                        <a href="{{ route('home') }}"
                            class="mt-3 flex items-center justify-center w-full h-12 rounded-xl border border-[var(--fe-line)] font-heading text-sm hover:bg-[var(--fe-cloud)] transition">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        @else
            {{-- ================= EMPTY CART ================= --}}
            <div class="flex flex-col items-center justify-center text-center py-20">
                <div class="w-20 h-20 rounded-2xl bg-[var(--fe-cloud)] flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-[var(--fe-ink)]/30" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h2 class="font-heading text-xl font-semibold mb-2">Your cart is empty</h2>
                <p class="text-sm text-[var(--fe-ink)]/50 mb-6 max-w-sm">Looks like you haven't added anything yet. Browse
                    the catalog and find your next training gear.</p>
                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-2 px-6 h-12 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
@endsection
