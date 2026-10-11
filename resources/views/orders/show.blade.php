@extends('layouts.customers')

@section('title', 'Order #FE-' . str_pad($order->id, 5, '0', STR_PAD_LEFT))

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- ================= HEADER ================= --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <a href="{{ route('orders.index') }}"
                    class="inline-flex items-center gap-1.5 text-sm text-[var(--fe-ink)]/50 hover:text-[var(--fe-ink)] transition mb-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Orders
                </a>
                <h1 class="font-heading text-2xl sm:text-3xl font-bold">Order
                    #FE-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h1>
                <p class="text-sm text-[var(--fe-ink)]/50 mt-1">Placed on
                    {{ $order->created_at?->format('M d, Y \a\t g:i A') ?? '—' }}</p>
            </div>

            @php
                $statusStyles = [
                    'Pending' => 'bg-amber-50 text-amber-600',
                    'Processing' => 'bg-[var(--fe-blue-100)] text-[var(--fe-blue)]',
                    'Shipped' => 'bg-[var(--fe-blue-100)] text-[var(--fe-blue)]',
                    'Delivered' => 'bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)]',
                    'Cancelled' => 'bg-red-50 text-[var(--fe-red)]',
                ];
            @endphp
            <span
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-heading font-semibold w-fit {{ $statusStyles[$order->status] ?? 'bg-[var(--fe-cloud)] text-[var(--fe-ink)]/60' }}">
                <span class="w-2 h-2 rounded-full bg-current"></span> {{ $order->status }}
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">

                {{-- ================= STATUS TIMELINE ================= --}}
                @php
                    $steps = ['Pending', 'Processing', 'Shipped', 'Delivered'];
                    $currentStep = array_search($order->status, $steps);
                @endphp
                <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6 sm:p-8">
                    @if ($order->status === 'Cancelled')
                        <div class="flex items-center gap-3 bg-red-50 text-[var(--fe-red)] rounded-xl px-4 py-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-sm font-medium">This order was cancelled.</p>
                        </div>
                    @else
                        <div class="flex items-center justify-between">
                            @foreach ($steps as $i => $step)
                                <div class="flex-1 flex flex-col items-center relative">
                                    @if ($i > 0)
                                        <div
                                            class="absolute right-1/2 top-4 w-full h-0.5 {{ $currentStep !== false && $i <= $currentStep ? 'bg-[var(--fe-emerald)]' : 'bg-[var(--fe-line)]' }}">
                                        </div>
                                    @endif
                                    <div
                                        class="relative z-10 w-8 h-8 rounded-full flex items-center justify-center font-heading text-xs font-semibold
                                            {{ $currentStep !== false && $i <= $currentStep ? 'bg-[var(--fe-emerald)] text-white' : 'bg-[var(--fe-cloud)] text-[var(--fe-ink)]/30 border border-[var(--fe-line)]' }}">
                                        @if ($currentStep !== false && $i < $currentStep)
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="3">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        @else
                                            {{ $i + 1 }}
                                        @endif
                                    </div>
                                    <p
                                        class="mt-2 text-xs font-heading font-medium text-center {{ $currentStep !== false && $i <= $currentStep ? 'text-[var(--fe-ink)]' : 'text-[var(--fe-ink)]/40' }}">
                                        {{ $step }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- ================= PRODUCTS PURCHASED ================= --}}
                <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-[var(--fe-line)]">
                        <h2 class="font-heading font-semibold">Products Purchased</h2>
                    </div>
                    <div class="divide-y divide-[var(--fe-line)]">
                        @forelse ($order->items as $item)
                            <div class="flex items-center gap-4 px-6 py-4">
                                <img src="{{ $item->product && $item->product->image
                                    ? asset('storage/' . $item->product->image)
                                    : asset('images/products/placeholder.jpg') }}"
                                    class="w-16 h-16 rounded-xl object-cover bg-[var(--fe-cloud)] shrink-0"
                                    alt="{{ $item->product->name ?? 'Product unavailable' }}">

                                <div class="min-w-0 flex-1">
                                    <p class="font-heading font-medium truncate">
                                        {{ $item->product->name ?? 'Product unavailable' }}
                                    </p>

                                    <p class="text-xs text-[var(--fe-ink)]/50 mt-0.5">
                                        Qty: {{ $item->quantity }} &times;
                                        Rs. {{ number_format($item->price, 2) }}
                                    </p>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="font-heading font-medium truncate">
                                        {{ $item->products->name ?? 'Product unavailable' }}</p>
                                    <p class="text-xs text-[var(--fe-ink)]/50 mt-0.5">Qty: {{ $item->quantity }} &times;
                                        Rs. {{ number_format($item->price, 2) }}</p>
                                </div>
                                <p class="font-heading font-semibold shrink-0">Rs.
                                    {{ number_format($item->quantity * $item->price, 2) }}</p>
                            </div>
                        @empty
                            <div class="px-6 py-10 text-center text-[var(--fe-ink)]/40 font-heading text-sm">No items found
                                for this order.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- ================= SIDE PANEL ================= --}}
            <div class="space-y-6">

                {{-- Payment / order summary --}}
                <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6">
                    <h2 class="font-heading font-semibold mb-4">Order Summary</h2>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-[var(--fe-ink)]/60">Subtotal</span>
                            <span class="font-medium">Rs. {{ number_format($order->total_amount ?? 0, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[var(--fe-ink)]/60">Payment Status</span>
                            <span
                                class="inline-flex px-2 py-0.5 rounded-full text-xs font-heading font-medium bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)]">
                                {{ $order->payment_status ?? 'Unpaid' }}
                            </span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center pt-4 mt-4 border-t border-[var(--fe-line)]">
                        <span class="font-heading font-semibold">Total</span>
                        <span class="font-display text-2xl">Rs. {{ number_format($order->total_amount ?? 0, 2) }}</span>
                    </div>
                </div>

                {{-- Shipping information --}}
                <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6">
                    <h2 class="font-heading font-semibold mb-4">Shipping Information</h2>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-[var(--fe-ink)]/50">Name</dt>
                            <dd class="font-medium">{{ $order->user->name ?? (auth()->user()->name ?? '—') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[var(--fe-ink)]/50">Address</dt>
                            <dd class="font-medium text-right max-w-[60%]">{{ $order->shipping_address ?? 'Not provided' }}
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[var(--fe-ink)]/50">Phone</dt>
                            <dd class="font-medium">{{ $order->phone ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
