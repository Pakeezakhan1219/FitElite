@extends('layouts.customers')

@section('title', 'Order confirmed')

@section('content')
    @php
        /**
         * NOTE ON DATA: OrderController@success() currently returns view('checkout.success')
         * with no compact() data — so $order isn't guaranteed to exist yet. This view
     * degrades gracefully with @isset so it won't break before store()/success()
         * are wired to actually create and pass an order. Once store() creates the
         * Order, pass it here: return view('checkout.success', compact('order'));
         */
    @endphp

    <div class="bg-[var(--fe-cloud)] min-h-screen flex items-center">
        <div class="max-w-xl mx-auto px-4 sm:px-6 py-16 w-full">

            <div class="bg-white border rounded-2xl overflow-hidden text-center" style="border-color: var(--fe-line);">
                {{-- speed-cut accent — the one bold moment on this page --}}
                <div class="h-2 w-full"
                    style="background: linear-gradient(90deg, var(--fe-emerald) 0%, var(--fe-blue) 100%); clip-path: polygon(0 0, 100% 0, 96% 100%, 0% 100%);">
                </div>

                <div class="p-10">
                    <div class="w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-6"
                        style="background: var(--fe-emerald-100);">
                        <svg class="w-8 h-8" style="color: var(--fe-emerald);" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <p class="font-heading text-sm uppercase tracking-widest text-[var(--fe-emerald)] mb-2">Order placed</p>
                    <h1 class="font-display text-4xl sm:text-5xl text-[var(--fe-ink)] mb-3 tracking-wide">THANK YOU</h1>

                    @isset($order)
                        <p class="text-[var(--fe-ink)]/60 mb-8">
                            Your order <span class="font-heading text-[var(--fe-ink)]">#{{ $order->id }}</span> is confirmed.
                            We'll email you once it ships.
                        </p>

                        <div class="text-left rounded-xl p-5 mb-8 space-y-2 text-sm" style="background: var(--fe-cloud);">
                            <div class="flex justify-between">
                                <span class="text-[var(--fe-ink)]/60">Order number</span>
                                <span class="font-medium text-[var(--fe-ink)]">#{{ $order->id }}</span>
                            </div>
                            @if (isset($order->total))
                                <div class="flex justify-between">
                                    <span class="text-[var(--fe-ink)]/60">Total</span>
                                    <span class="font-medium text-[var(--fe-ink)]">Rs
                                        {{ number_format($order->total, 0) }}</span>
                                </div>
                            @endif
                            @if (isset($order->created_at))
                                <div class="flex justify-between">
                                    <span class="text-[var(--fe-ink)]/60">Placed on</span>
                                    <span
                                        class="font-medium text-[var(--fe-ink)]">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="text-[var(--fe-ink)]/60 mb-8">
                            Your order has been placed. Check your orders page for the full details.
                        </p>
                    @endisset

                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="{{ route('orders.index') }}"
                            class="font-heading text-sm px-6 py-3 rounded-lg text-white bg-[var(--fe-emerald)] hover:bg-[var(--fe-emerald-dk)] transition">
                            View my orders
                        </a>
                        <a href="{{ route('products.index') }}"
                            class="font-heading text-sm px-6 py-3 rounded-lg text-[var(--fe-ink)] border hover:bg-[var(--fe-cloud)] transition"
                            style="border-color: var(--fe-line);">
                            Continue shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
