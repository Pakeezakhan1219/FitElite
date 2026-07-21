@extends('layouts.admin')

@section('title', 'Order #FE-' . str_pad($order->id, 5, '0', STR_PAD_LEFT))
@section('page-title', 'Order #FE-' . str_pad($order->id, 5, '0', STR_PAD_LEFT))
@section('page-subtitle', 'Placed on ' . ($order->created_at?->format('M d, Y \a\t g:i A') ?? '—'))

@section('page-actions')
    <a href="{{ route('admin.orders.index') }}"
        class="flex items-center gap-2 px-4 h-11 rounded-xl bg-[var(--fe-ink)] text-white font-heading text-sm hover:bg-[var(--fe-charcoal)] transition">
        Back to Orders
    </a>
@endsection

@section('content')

    @php
        $steps = ['Pending', 'Processing', 'Shipped', 'Delivered'];
        $currentStep = array_search($order->status, $steps);
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 space-y-6">

            {{-- ================= STATUS TIMELINE ================= --}}
            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6 sm:p-8">
                @if ($order->status === 'Cancelled')
                    <div class="flex items-center gap-3 bg-red-50 text-[var(--fe-red)] rounded-xl px-4 py-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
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
                    <h3 class="font-heading font-semibold">Products Purchased</h3>
                </div>
                <div class="divide-y divide-[var(--fe-line)]">
                    {{-- Admin OrderController@show doesn't eager-load items — add ->load('items.product')
                         there if you want to avoid N+1 queries here. --}}
                    @forelse ($order->items ?? [] as $item)
                        <div class="flex items-center gap-4 px-6 py-4">
                            <img src="{{ $item->product->image ? asset('storage/' . $item->product->image) : asset('images/products/placeholder.jpg') }}"
                                class="w-14 h-14 rounded-lg object-cover bg-[var(--fe-cloud)] shrink-0"
                                alt="{{ $item->product->name ?? 'Product' }}">
                            <div class="min-w-0 flex-1">
                                <p class="font-heading font-medium truncate">
                                    {{ $item->product->name ?? 'Product unavailable' }}</p>
                                <p class="text-xs text-[var(--fe-ink)]/50 mt-0.5">Qty: {{ $item->quantity }} &times; Rs.
                                    {{ number_format($item->price, 2) }}</p>
                            </div>
                            <p class="font-heading font-semibold shrink-0">Rs.
                                {{ number_format($item->quantity * $item->price, 2) }}</p>
                        </div>
                    @empty
                        <div class="px-6 py-10 text-center text-[var(--fe-ink)]/40 font-heading text-sm">No items found for
                            this order.</div>
                    @endforelse
                </div>
                <div class="px-6 py-4 bg-[var(--fe-cloud)] flex items-center justify-between">
                    <p class="font-heading font-semibold">Order Total</p>
                    <p class="font-display text-2xl">Rs. {{ number_format($order->total ?? 0, 2) }}</p>
                </div>
            </div>
        </div>

        {{-- ================= SIDE PANEL ================= --}}
        <div class="space-y-6">

            {{-- Update status --}}
            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6">
                <h3 class="font-heading font-semibold mb-4">Update Status</h3>
                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <select name="status"
                        class="w-full h-11 px-4 rounded-xl border border-[var(--fe-line)] outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm bg-white">
                        @foreach (['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'] as $status)
                            <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                {{ $status }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                        class="w-full px-4 h-11 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
                        Save Status
                    </button>
                </form>
            </div>

            {{-- Customer / shipping info --}}
            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6">
                <h3 class="font-heading font-semibold mb-4">Shipping Information</h3>
                <div class="flex items-center gap-3 mb-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($order->user->name ?? 'Guest') }}&background=E4F6ED&color=0B7A4E"
                        class="w-10 h-10 rounded-full" alt="{{ $order->user->name ?? 'Guest' }}">
                    <div class="min-w-0">
                        <p class="font-heading font-medium truncate">{{ $order->user->name ?? 'Guest' }}</p>
                        <p class="text-xs text-[var(--fe-ink)]/50 truncate">{{ $order->user->email ?? '—' }}</p>
                    </div>
                </div>
                <dl class="space-y-3 text-sm pt-4 border-t border-[var(--fe-line)]">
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

            {{-- Payment status --}}
            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6">
                <h3 class="font-heading font-semibold mb-4">Payment</h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-[var(--fe-ink)]/50">Method</dt>
                        <dd class="font-medium">{{ $order->payment_method ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between items-center">
                        <dt class="text-[var(--fe-ink)]/50">Status</dt>
                        <dd>
                            <span
                                class="inline-flex px-2.5 py-1 rounded-full text-xs font-heading font-medium bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)]">
                                {{ $order->payment_status ?? 'Unpaid' }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
@endsection
