{{--
    Expects (optional — page degrades gracefully):
      $recentOrders — Order collection for the logged-in user, most recent first
      $orderCount, $totalSpent — summary figures, if you compute them in the controller
    None of these are guaranteed yet since no dashboard controller was provided.
--}}
@extends('layouts.customers')

@section('title', 'My Dashboard')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- ================= WELCOME ================= --}}
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 mb-10">
            <img src="{{ auth()->user()->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name ?? 'Athlete') . '&background=0FA968&color=fff&size=128' }}"
                class="w-16 h-16 rounded-2xl object-cover" alt="{{ auth()->user()->name ?? 'Athlete' }}">
            <div>
                <p class="font-heading text-xs uppercase tracking-[0.2em] text-[var(--fe-emerald-dk)] mb-1">Welcome back</p>
                <h1 class="font-display text-3xl sm:text-4xl">{{ auth()->user()->name ?? 'Athlete' }}</h1>
            </div>
        </div>

        {{-- ================= SUMMARY CARDS ================= --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 mb-10">
            <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-5 sm:p-6">
                <div class="w-10 h-10 rounded-xl bg-[var(--fe-emerald-100)] flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <p class="font-display text-3xl leading-none">{{ $orderCount ?? ($recentOrders->count() ?? 0) }}</p>
                <p class="text-xs text-[var(--fe-ink)]/50 font-heading mt-1.5">Total Orders</p>
            </div>

            <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-5 sm:p-6">
                <div class="w-10 h-10 rounded-xl bg-[var(--fe-blue-100)] flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-[var(--fe-blue)]" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8c-1.7 0-3 .9-3 2s1.3 2 3 2 3 .9 3 2-1.3 2-3 2m0-8c1.1 0 2.1.4 2.6 1.1M12 8V6m0 10v2m9-6a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="font-display text-3xl leading-none">Rs. {{ number_format($totalSpent ?? 0, 0) }}</p>
                <p class="text-xs text-[var(--fe-ink)]/50 font-heading mt-1.5">Total Spent</p>
            </div>

            <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-5 sm:p-6">
                <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-[var(--fe-red)]" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4.318 6.318a4.5 4.5 0 010-6.364m0 6.364L12 14l7.682-7.682a4.5 4.5 0 10-6.364-6.364L12 1.272l-1.318-1.318a4.5 4.5 0 00-6.364 6.364z" />
                    </svg>
                </div>
                {{-- Wishlist count — backend not built yet --}}
                <p class="font-display text-3xl leading-none">0</p>
                <p class="text-xs text-[var(--fe-ink)]/50 font-heading mt-1.5">Wishlist Items</p>
            </div>

            <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-5 sm:p-6">
                <div class="w-10 h-10 rounded-xl bg-[var(--fe-cloud)] flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-[var(--fe-ink)]/70" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="font-display text-3xl leading-none">Active</p>
                <p class="text-xs text-[var(--fe-ink)]/50 font-heading mt-1.5">Account Status</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">

            {{-- ================= RECENT ORDERS ================= --}}
            <div class="lg:col-span-2 bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-6 py-5 border-b border-[var(--fe-line)]">
                    <h2 class="font-heading font-semibold">Recent Orders</h2>
                    <a href="{{ route('orders.index') }}"
                        class="text-sm font-heading text-[var(--fe-emerald-dk)] hover:underline">View all</a>
                </div>

                @php $orders = $recentOrders ?? collect(); @endphp

                @if ($orders->count())
                    <div class="divide-y divide-[var(--fe-line)]">
                        @php
                            $statusStyles = [
                                'Pending' => 'bg-amber-50 text-amber-600',
                                'Processing' => 'bg-[var(--fe-blue-100)] text-[var(--fe-blue)]',
                                'Shipped' => 'bg-[var(--fe-blue-100)] text-[var(--fe-blue)]',
                                'Delivered' => 'bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)]',
                                'Cancelled' => 'bg-red-50 text-[var(--fe-red)]',
                            ];
                        @endphp
                        @foreach ($orders->take(5) as $order)
                            <div class="flex items-center justify-between px-6 py-4">
                                <div>
                                    <p class="font-heading font-medium text-sm">
                                        #FE-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
                                    <p class="text-xs text-[var(--fe-ink)]/50 mt-0.5">
                                        {{ $order->created_at?->format('M d, Y') ?? '—' }}</p>
                                </div>
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-heading font-medium {{ $statusStyles[$order->status] ?? 'bg-[var(--fe-cloud)] text-[var(--fe-ink)]/60' }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span> {{ $order->status }}
                                </span>
                                <p class="font-heading font-semibold text-sm w-24 text-right">Rs.
                                    {{ number_format($order->total_amount ?? 0, 2) }}</p>
                                <a href="{{ route('orders.show', $order) }}"
                                    class="p-2 rounded-lg border border-[var(--fe-line)] hover:bg-[var(--fe-cloud)] transition shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="px-6 py-14 text-center">
                        <p class="text-[var(--fe-ink)]/40 font-heading text-sm mb-4">No orders yet.</p>
                        <a href="{{ route('products.index') }}"
                            class="inline-flex items-center gap-2 px-5 h-10 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
                            Start Shopping
                        </a>
                    </div>
                @endif
            </div>

            {{-- ================= QUICK ACTIONS ================= --}}
            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6">
                <h2 class="font-heading font-semibold mb-4">Quick Actions</h2>
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('products.index') }}"
                        class="flex flex-col gap-2 p-4 rounded-xl bg-[var(--fe-cloud)] hover:bg-[var(--fe-emerald-100)] transition">
                        <svg class="w-5 h-5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span class="font-heading text-xs font-medium">Browse Products</span>
                    </a>
                    <a href="{{ route('cart.index') }}"
                        class="flex flex-col gap-2 p-4 rounded-xl bg-[var(--fe-cloud)] hover:bg-[var(--fe-emerald-100)] transition">
                        <svg class="w-5 h-5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span class="font-heading text-xs font-medium">My Cart</span>
                    </a>
                    {{-- Wishlist — backend not built yet --}}
                    <a href="{{ route('wishlist.index') }}"
                        class="flex flex-col gap-2 p-4 rounded-xl bg-[var(--fe-cloud)] hover:bg-[var(--fe-emerald-100)] transition">
                        <svg class="w-5 h-5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4.318 6.318a4.5 4.5 0 010-6.364m0 6.364L12 14l7.682-7.682a4.5 4.5 0 10-6.364-6.364L12 1.272l-1.318-1.318a4.5 4.5 0 00-6.364 6.364z" />
                        </svg>
                        <span class="font-heading text-xs font-medium">Wishlist</span>
                    </a>
                    <a href="{{ route('orders.index') }}"
                        class="flex flex-col gap-2 p-4 rounded-xl bg-[var(--fe-cloud)] hover:bg-[var(--fe-emerald-100)] transition">
                        <svg class="w-5 h-5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span class="font-heading text-xs font-medium">My Orders</span>
                    </a>
                    {{-- BMI Calculator — page exists (customers/bmi/index.blade.php), route not confirmed yet --}}
                    <a href="{{ route('bmi.index') }}"
                        class="flex flex-col gap-2 p-4 rounded-xl bg-[var(--fe-cloud)] hover:bg-[var(--fe-emerald-100)] transition">
                        <svg class="w-5 h-5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 7h6m0 10v-3m-3 3v-6m-3 6v-9m12 9V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2z" />
                        </svg>
                        <span class="font-heading text-xs font-medium">BMI Calculator</span>
                    </a>
                    {{-- AI Goal Matcher — future feature, no route yet --}}
                    <a href="#"
                        class="flex flex-col gap-2 p-4 rounded-xl bg-[var(--fe-cloud)] hover:bg-[var(--fe-emerald-100)] transition relative">
                        <span
                            class="absolute top-2 right-2 text-[9px] font-heading font-semibold px-1.5 py-0.5 rounded-full bg-[var(--fe-emerald)] text-white">Soon</span>
                        <svg class="w-5 h-5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span class="font-heading text-xs font-medium">Goal Matcher</span>
                    </a>
                    {{-- AI Assistant — opens the floating chatbot widget from the layout --}}
                    <a href="#" onclick="event.preventDefault()"
                        class="flex flex-col gap-2 p-4 rounded-xl bg-[var(--fe-cloud)] hover:bg-[var(--fe-emerald-100)] transition relative">
                        <span
                            class="absolute top-2 right-2 text-[9px] font-heading font-semibold px-1.5 py-0.5 rounded-full bg-[var(--fe-emerald)] text-white">Soon</span>
                        <svg class="w-5 h-5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <span class="font-heading text-xs font-medium">AI Assistant</span>
                    </a>
                    <a href="{{ route('profile.edit') }}"
                        class="col-span-2 flex items-center justify-center gap-2 p-3.5 rounded-xl border border-[var(--fe-line)] hover:bg-[var(--fe-cloud)] transition">
                        <svg class="w-4 h-4 text-[var(--fe-ink)]/60" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="font-heading text-xs font-medium">Profile Settings</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- ================= CHART PLACEHOLDERS ================= --}}
        {{--
        Sample/placeholder data only — not real figures. Replace with actual query
        results (e.g. monthly order totals) and wire up a charting lib (Chart.js /
        Recharts) once real data is available.
    --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-heading font-semibold">Order Activity</h2>
                    <span
                        class="text-[10px] font-heading font-semibold px-2 py-1 rounded-full bg-[var(--fe-cloud)] text-[var(--fe-ink)]/40">Sample
                        data</span>
                </div>
                {{-- Simple placeholder bar chart built from static sample values --}}
                <div class="flex items-end gap-3 h-40">
                    @foreach ([30, 55, 40, 70, 45, 80, 60] as $i => $value)
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full rounded-t-lg bg-[var(--fe-emerald)]"
                                style="height: {{ $value }}%; opacity: {{ 0.4 + $value / 200 }}"></div>
                            <span
                                class="text-[10px] text-[var(--fe-ink)]/40 font-heading">{{ ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'][$i] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-heading font-semibold">Spending History</h2>
                    <span
                        class="text-[10px] font-heading font-semibold px-2 py-1 rounded-full bg-[var(--fe-cloud)] text-[var(--fe-ink)]/40">Sample
                        data</span>
                </div>
                {{-- Placeholder line chart rendered as an inline SVG polyline with static sample points --}}
                <svg viewBox="0 0 280 140" class="w-full h-40">
                    <polyline points="0,110 40,90 80,95 120,60 160,70 200,35 240,45 280,20" fill="none"
                        stroke="var(--fe-emerald)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                    <polyline points="0,110 40,90 80,95 120,60 160,70 200,35 240,45 280,20 280,140 0,140"
                        fill="var(--fe-emerald-100)" opacity="0.5" stroke="none" />
                </svg>
                <div class="flex justify-between text-[10px] text-[var(--fe-ink)]/40 font-heading mt-2">
                    <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span><span>Jul</span>
                </div>
            </div>
        </div>
    </div>
@endsection
