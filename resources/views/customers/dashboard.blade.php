{{--
    Expects (optional — page degrades gracefully):
      $recentOrders — Order collection for the logged-in user, most recent first
      $orderCount, $totalSpent — summary figures, if you compute them in the controller
    None of these are guaranteed yet since no dashboard controller was provided.
--}}
@extends('layouts.customers')

@section('title', 'My Dashboard')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- ================= HERO: identity + scoreboard ================= --}}
        <div
            class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 pb-8 mb-8 border-b border-[var(--fe-line)]">
            <div class="flex items-center gap-4">
                <img src="{{ auth()->user()->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name ?? 'Athlete') . '&background=0FA968&color=fff&size=128' }}"
                    class="w-14 h-14 rounded-2xl object-cover" alt="{{ auth()->user()->name ?? 'Athlete' }}">
                <div>
                    <h1 class="font-display text-3xl sm:text-4xl leading-tight">{{ auth()->user()->name ?? 'Athlete' }}</h1>
                    <p class="text-sm text-[var(--fe-ink)]/50 mt-1">Good to see you back.</p>
                </div>
            </div>

            {{-- Scoreboard strip replaces the four identical stat cards — one bordered
                 unit with divided cells reads as a single instrument, not a card grid. --}}
            <div
                class="flex divide-x divide-[var(--fe-line)] border border-[var(--fe-line)] rounded-2xl bg-white overflow-hidden self-start lg:self-auto">
                <div class="px-5 sm:px-6 py-3.5 text-center min-w-[92px]">
                    <p class="font-display text-2xl leading-none">{{ $orderCount ?? ($recentOrders->count() ?? 0) }}</p>
                    <p class="text-[11px] text-[var(--fe-ink)]/50 mt-1.5">Orders</p>
                </div>
                <div class="px-5 sm:px-6 py-3.5 text-center min-w-[110px]">
                    <p class="font-display text-2xl leading-none">Rs. {{ number_format($totalSpent ?? 0, 0) }}</p>
                    <p class="text-[11px] text-[var(--fe-ink)]/50 mt-1.5">Spent</p>
                </div>
                <div class="px-5 sm:px-6 py-3.5 text-center min-w-[92px]">
                    <p class="font-display text-2xl leading-none text-[var(--fe-emerald-dk)]">Active</p>
                    <p class="text-[11px] text-[var(--fe-ink)]/50 mt-1.5">Status</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- ================= RECENT ORDERS ================= --}}
            <div class="lg:col-span-2 bg-white rounded-2xl border border-[var(--fe-line)] overflow-hidden">
                <div class="flex items-center justify-between px-6 py-5 border-b border-[var(--fe-line)]">
                    <h2 class="font-heading font-semibold">Recent orders</h2>
                    <a href="{{ route('orders.index') }}"
                        class="text-sm font-heading text-[var(--fe-emerald-dk)] hover:underline">View all</a>
                </div>

                @php
                    $orders = $recentOrders ?? collect();
                    $statusColors = [
                        'Pending' => 'var(--fe-ink)',
                        'Processing' => 'var(--fe-blue)',
                        'Shipped' => 'var(--fe-blue)',
                        'Delivered' => 'var(--fe-emerald)',
                        'Cancelled' => 'var(--fe-red)',
                    ];
                    $statusText = [
                        'Pending' => 'text-[var(--fe-ink)]/60',
                        'Processing' => 'text-[var(--fe-blue)]',
                        'Shipped' => 'text-[var(--fe-blue)]',
                        'Delivered' => 'text-[var(--fe-emerald-dk)]',
                        'Cancelled' => 'text-[var(--fe-red)]',
                    ];
                @endphp

                @if ($orders->count())
                    <div class="divide-y divide-[var(--fe-line)]">
                        @foreach ($orders->take(5) as $order)
                            <a href="{{ route('orders.show', $order) }}"
                                class="flex items-center gap-4 pl-5 pr-6 py-4 hover:bg-[var(--fe-cloud)]/60 transition-colors">
                                {{-- Status carried as a left rule, not a separate pill icon --}}
                                <span class="w-1 self-stretch rounded-full shrink-0"
                                    style="background-color: {{ $statusColors[$order->status] ?? 'var(--fe-line)' }}"></span>

                                <div class="min-w-0 flex-1">
                                    <p class="font-heading font-medium text-sm">
                                        #FE-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                    </p>
                                    <p class="text-xs text-[var(--fe-ink)]/50 mt-0.5">
                                        {{ $order->created_at?->format('M d, Y') ?? '—' }}
                                    </p>
                                </div>

                                <p
                                    class="font-heading text-xs font-medium {{ $statusText[$order->status] ?? 'text-[var(--fe-ink)]/60' }} w-20 shrink-0">
                                    {{ $order->status }}
                                </p>

                                <p class="font-heading font-semibold text-sm w-24 text-right shrink-0">
                                    Rs. {{ number_format($order->total_amount ?? 0, 2) }}
                                </p>

                                <svg class="w-4 h-4 text-[var(--fe-ink)]/30 shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="px-6 py-16 text-center">
                        <p class="text-[var(--fe-ink)]/50 text-sm mb-4">No orders yet — your training kit is one click away.
                        </p>
                        <a href="{{ route('products.index') }}"
                            class="inline-flex items-center gap-2 px-5 h-10 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
                            Start shopping
                        </a>
                    </div>
                @endif
            </div>

            {{-- ================= QUICK ACTIONS ================= --}}
            {{-- A single stacked list rather than a grid of identical icon tiles:
                 each row can carry different weight (primary, plain, "soon"). --}}
            <div class="bg-white rounded-2xl border border-[var(--fe-line)] overflow-hidden">
                <div class="px-6 py-5 border-b border-[var(--fe-line)]">
                    <h2 class="font-heading font-semibold">Quick actions</h2>
                </div>

                <div class="divide-y divide-[var(--fe-line)]">
                    <a href="{{ route('products.index') }}"
                        class="flex items-center gap-3.5 px-6 py-4 hover:bg-[var(--fe-cloud)]/60 transition-colors">
                        <span
                            class="w-9 h-9 rounded-lg bg-[var(--fe-emerald-100)] flex items-center justify-center shrink-0">
                            <svg class="w-4.5 h-4.5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </span>
                        <span class="font-heading text-sm flex-1">Browse products</span>
                        <svg class="w-4 h-4 text-[var(--fe-ink)]/30" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

                    <a href="{{ route('cart.index') }}"
                        class="flex items-center gap-3.5 px-6 py-4 hover:bg-[var(--fe-cloud)]/60 transition-colors">
                        <span
                            class="w-9 h-9 rounded-lg bg-[var(--fe-emerald-100)] flex items-center justify-center shrink-0">
                            <svg class="w-4.5 h-4.5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </span>
                        <span class="font-heading text-sm flex-1">My cart</span>
                        <svg class="w-4 h-4 text-[var(--fe-ink)]/30" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

                    <a href="{{ route('orders.index') }}"
                        class="flex items-center gap-3.5 px-6 py-4 hover:bg-[var(--fe-cloud)]/60 transition-colors">
                        <span
                            class="w-9 h-9 rounded-lg bg-[var(--fe-emerald-100)] flex items-center justify-center shrink-0">
                            <svg class="w-4.5 h-4.5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </span>
                        <span class="font-heading text-sm flex-1">My orders</span>
                        <svg class="w-4 h-4 text-[var(--fe-ink)]/30" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

                    {{-- Wishlist — backend not built yet, so the count is folded in here
                         rather than given a false top-level stat card. --}}
                    <a href="{{ route('wishlist.index') }}"
                        class="flex items-center gap-3.5 px-6 py-4 hover:bg-[var(--fe-cloud)]/60 transition-colors">
                        <span class="w-9 h-9 rounded-lg bg-red-50 flex items-center justify-center shrink-0">
                            <svg class="w-4.5 h-4.5 text-[var(--fe-red)]" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4.318 6.318a4.5 4.5 0 010-6.364m0 6.364L12 14l7.682-7.682a4.5 4.5 0 10-6.364-6.364L12 1.272l-1.318-1.318a4.5 4.5 0 00-6.364 6.364z" />
                            </svg>
                        </span>
                        <span class="font-heading text-sm flex-1">Wishlist</span>
                        <span class="text-xs text-[var(--fe-ink)]/40">0</span>
                    </a>

                    {{-- BMI Calculator — page exists (customers/bmi/index.blade.php) --}}
                    <a href="{{ route('bmi.index') }}"
                        class="flex items-center gap-3.5 px-6 py-4 hover:bg-[var(--fe-cloud)]/60 transition-colors">
                        <span class="w-9 h-9 rounded-lg bg-[var(--fe-blue-100)] flex items-center justify-center shrink-0">
                            <svg class="w-4.5 h-4.5 text-[var(--fe-blue)]" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 7h6m0 10v-3m-3 3v-6m-3 6v-9m12 9V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2z" />
                            </svg>
                        </span>
                        <span class="font-heading text-sm flex-1">BMI calculator</span>
                        <svg class="w-4 h-4 text-[var(--fe-ink)]/30" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

                    

                    
                    {{-- AI Assistant — opens the floating chatbot widget --}}
                    <button type="button" onclick="openChatbot()"
                        class="w-full flex items-center gap-3.5 px-6 py-4 hover:bg-[var(--fe-cloud)]/60 transition-colors text-left">
                        <span class="w-9 h-9 rounded-lg bg-[var(--fe-cloud)] flex items-center justify-center shrink-0">
                            <svg class="w-4.5 h-4.5 text-[var(--fe-ink)]/70" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </span>

                        <span class="font-heading text-sm flex-1">AI Assistant</span>

                        <span
                            class="text-[11px] font-heading font-medium px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">
                            AI
                        </span>
                    </button>

                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center justify-center gap-2 px-6 py-4 border-t border-[var(--fe-line)] hover:bg-[var(--fe-cloud)]/60 transition-colors">
                        <svg class="w-4 h-4 text-[var(--fe-ink)]/50" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="font-heading text-sm text-[var(--fe-ink)]/70">Profile settings</span>
                    </a>
                </div>
            </div>
        </div>

    @endsection
