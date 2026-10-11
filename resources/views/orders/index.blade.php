@extends('layouts.customers')

@section('title', 'My Orders')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="mb-8">
            <h1 class="font-heading text-2xl sm:text-3xl font-bold">My Orders</h1>
            <p class="text-sm text-[var(--fe-ink)]/50 mt-1">Track and review your past purchases.</p>
        </div>

        @if ($orders->count())

            {{-- ================= DESKTOP TABLE ================= --}}
            <div class="hidden md:block bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr
                            class="text-left text-[var(--fe-ink)]/40 font-heading text-xs uppercase tracking-wide border-b border-[var(--fe-line)]">
                            <th class="px-6 py-3 font-medium">Order</th>
                            <th class="px-6 py-3 font-medium">Date</th>
                            <th class="px-6 py-3 font-medium">Status</th>
                            <th class="px-6 py-3 font-medium text-right">Total</th>
                            <th class="px-6 py-3 font-medium text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--fe-line)]">
                        @php
                            $statusStyles = [
                                'Pending' => 'bg-amber-50 text-amber-600',
                                'Processing' => 'bg-[var(--fe-blue-100)] text-[var(--fe-blue)]',
                                'Shipped' => 'bg-[var(--fe-blue-100)] text-[var(--fe-blue)]',
                                'Delivered' => 'bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)]',
                                'Cancelled' => 'bg-red-50 text-[var(--fe-red)]',
                            ];
                        @endphp
                        @foreach ($orders as $order)
                            <tr class="hover:bg-[var(--fe-cloud)] transition">
                                <td class="px-6 py-4 font-heading font-medium">
                                    #FE-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-6 py-4 text-[var(--fe-ink)]/60">
                                    {{ $order->created_at?->format('M d, Y') ?? '—' }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-heading font-medium {{ $statusStyles[$order->status] ?? 'bg-[var(--fe-cloud)] text-[var(--fe-ink)]/60' }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span> {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-heading font-semibold">Rs.
                                    {{ number_format($order->total_amount ?? 0, 2) }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('orders.show', $order) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[var(--fe-line)] text-xs font-heading font-medium hover:bg-[var(--fe-cloud)] transition">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- ================= MOBILE CARDS ================= --}}
            <div class="md:hidden space-y-4">
                @foreach ($orders as $order)
                    <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-5">
                        <div class="flex items-center justify-between mb-3">
                            <p class="font-heading font-semibold">#FE-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-heading font-medium {{ $statusStyles[$order->status] ?? 'bg-[var(--fe-cloud)] text-[var(--fe-ink)]/60' }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span> {{ $order->status }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-sm mb-4">
                            <span class="text-[var(--fe-ink)]/50">{{ $order->created_at?->format('M d, Y') ?? '—' }}</span>
                            <span class="font-heading font-semibold">Rs. {{ number_format($order->total ?? 0, 2) }}</span>
                        </div>
                        <a href="{{ route('orders.show', $order) }}"
                            class="flex items-center justify-center w-full h-10 rounded-xl border border-[var(--fe-line)] font-heading text-sm hover:bg-[var(--fe-cloud)] transition">
                            View Details
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            {{-- ================= EMPTY STATE ================= --}}
            <div
                class="flex flex-col items-center justify-center text-center py-20 bg-white rounded-2xl border border-[var(--fe-line)]">
                <div class="w-20 h-20 rounded-2xl bg-[var(--fe-cloud)] flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-[var(--fe-ink)]/30" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <h2 class="font-heading text-xl font-semibold mb-2">No orders yet</h2>
                <p class="text-sm text-[var(--fe-ink)]/50 mb-6 max-w-sm">When you place an order, it'll show up here so you
                    can track it.</p>
                <a href="{{ route('products.index') }}"
                    class="inline-flex items-center gap-2 px-6 h-12 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
                    Start Shopping
                </a>
            </div>
        @endif

        {{-- ================= ML PRODUCT RECOMMENDATIONS ================= --}}
<div class="mt-10 w-full min-w-0">
    <x-product-recommendations
        :recommended-products="$recommendedProducts ?? collect()"
    />
</div>
    </div>
@endsection
