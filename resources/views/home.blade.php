@extends('layouts.customers')

@section('title', 'FitElite — Premium Fitness & Sports Gear')

@push('styles')
<style>
    .fe-3d-plate {
        position: relative;
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .fe-3d-plate::before {
        content: "";
        position: absolute;
        inset: 10px -10px -10px 10px;
        border-radius: 1.5rem;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.28), rgba(15, 23, 42, 0.12));
        z-index: 0;
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .fe-3d-plate:hover {
        transform: translate(-3px, -3px);
    }
    .fe-3d-plate:hover::before {
        transform: translate(4px, 4px);
    }

    .fe-depth-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow:
            0 1px 2px rgba(15, 23, 42, 0.04),
            0 12px 28px -12px rgba(15, 23, 42, 0.12);
        transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .fe-depth-card:hover {
        transform: translateY(-5px) perspective(900px) rotateX(2deg);
        box-shadow:
            0 4px 10px rgba(15, 23, 42, 0.06),
            0 22px 40px -14px rgba(15, 23, 42, 0.18);
    }

    .fe-press-emerald {
        background: linear-gradient(180deg, var(--fe-emerald) 0%, var(--fe-emerald-dk) 100%);
        box-shadow:
            0 5px 0 #065f46,
            0 14px 24px -8px rgba(16, 185, 129, 0.5);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .fe-press-emerald:hover {
        transform: translateY(-2px);
        box-shadow:
            0 7px 0 #065f46,
            0 18px 28px -8px rgba(16, 185, 129, 0.55);
    }
    .fe-press-emerald:active {
        transform: translateY(4px);
        box-shadow:
            0 1px 0 #065f46,
            0 6px 12px -4px rgba(16, 185, 129, 0.4);
    }
</style>
@endpush

@section('content')
<div class="bg-[#F7F9F8] text-[var(--fe-ink)]">

    {{-- ================= SPLIT 3D HERO ================= --}}
    <section class="relative bg-[var(--fe-ink)] text-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-28 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

                <div class="lg:col-span-6 space-y-6">
                    <p class="font-heading text-xs font-semibold uppercase tracking-[0.28em] text-[var(--fe-emerald)]">
                        Performance Gear • Strength &amp; Track
                    </p>
                    <h1 class="font-display text-5xl sm:text-7xl leading-[0.94] tracking-tight">
                        BUILT FOR SPEED. <span class="text-[var(--fe-emerald)]">MADE TO LIFT.</span>
                    </h1>
                    <p class="text-white/70 text-base sm:text-lg max-w-xl leading-relaxed">
                        Training equipment, gym essentials, and track gear built for daily sessions and serious progression.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('products.index') }}"
                            class="fe-press-emerald inline-flex items-center gap-2.5 px-7 h-13 rounded-xl font-heading font-semibold text-white">
                            Explore Gear
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>

                        @guest
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center justify-center px-6 h-13 rounded-xl border border-white/20 bg-white/5 font-heading font-semibold text-sm hover:bg-white/10 transition">
                                Create Account
                            </a>
                            <a href="{{ route('login') }}"
                                class="font-heading text-sm text-white/60 hover:text-white transition px-2">
                                Log in
                            </a>
                        @else
                            <a href="{{ route('customers.dashboard') }}"
                                class="inline-flex items-center justify-center px-6 h-13 rounded-xl border border-white/20 bg-white/5 font-heading font-semibold text-sm hover:bg-white/10 transition">
                                Go to Dashboard
                            </a>
                        @endguest
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="fe-3d-plate">
                        <div class="relative z-10 rounded-3xl overflow-hidden border border-white/15 bg-[var(--fe-charcoal)] shadow-2xl aspect-[16/11]">
                            <img src="https://media.istockphoto.com/id/2218966902/photo/young-adult-bodybuilder-lifting-weights-in-modern-gym.jpg?s=612x612&w=0&k=20&c=e2ToTxm3vjuV3ut9Nhsl9eKNHeVgb_cem8bXxmWtY88="
                                alt="Athlete lifting a loaded barbell on shoulders in a modern gym"
                                class="w-full h-full object-cover object-top">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between text-xs font-heading">
                                <span class="px-3 py-1.5 rounded-lg bg-black/65 backdrop-blur border border-white/15 text-white">
                                    Free Shipping Over Rs. 5,000
                                </span>
                                <span class="px-3 py-1.5 rounded-lg bg-[var(--fe-emerald)] text-white font-semibold shadow">
                                    4.8 ★ Rated
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ================= OVERLAPPING 3D METRIC BAR ================= --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-14 relative z-20">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ([
                ['value' => '10K+', 'label' => 'Athletes Served'],
                ['value' => '500+', 'label' => 'Stocked Items'],
                ['value' => 'Rs. 5,000', 'label' => 'Free Shipping Threshold'],
                ['value' => '24/7', 'label' => 'Order Support'],
            ] as $metric)
                <div class="fe-depth-card rounded-2xl px-5 py-4 flex items-center justify-between">
                    <div>
                        <p class="font-display text-3xl text-[var(--fe-ink)]">{{ $metric['value'] }}</p>
                        <p class="font-heading text-xs uppercase tracking-wider text-[var(--fe-ink)]/55 mt-0.5">{{ $metric['label'] }}</p>
                    </div>
                    <span class="w-2.5 h-8 rounded-full bg-[var(--fe-emerald)]/25 border border-[var(--fe-emerald)]/40"></span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ================= CATEGORIES (3D PERSPECTIVE STRIP) ================= --}}
    <section id="categories" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <p class="font-heading text-xs font-semibold uppercase tracking-[0.22em] text-[var(--fe-emerald-dk)] mb-1.5">
                    Departments
                </p>
                <h2 class="font-display text-4xl sm:text-5xl">Shop by Category</h2>
            </div>
            <a href="{{ route('categories.index') }}"
                class="inline-flex items-center gap-1.5 font-heading text-sm font-semibold text-[var(--fe-emerald-dk)] hover:underline">
                All Categories
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>

        @php
            $categories = $categories ?? collect();
        @endphp

        @if ($categories->count())
            <div class="flex gap-5 overflow-x-auto pb-4 snap-x snap-mandatory lg:grid lg:grid-cols-4 lg:overflow-visible">
                @foreach ($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->id]) }}"
                        class="snap-start shrink-0 w-72 lg:w-auto fe-depth-card rounded-2xl overflow-hidden group flex flex-col">
                        <div class="relative h-44 bg-[var(--fe-charcoal)] overflow-hidden">
                            @if ($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-[var(--fe-charcoal)] to-[var(--fe-ink)] flex items-center justify-center">
                                    <span class="font-display text-2xl text-white/30">{{ Str::upper(Str::substr($category->name, 0, 2)) }}</span>
                                </div>
                            @endif

                            @if (isset($category->products_count))
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-black/70 text-white font-heading text-xs">
                                    {{ $category->products_count }} {{ Str::plural('item', $category->products_count) }}
                                </span>
                            @endif
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between bg-white">
                            <div>
                                <h3 class="font-heading font-bold text-base text-[var(--fe-ink)] mb-1">
                                    {{ $category->name }}
                                </h3>
                                @if ($category->description)
                                    <p class="text-xs text-[var(--fe-ink)]/60 line-clamp-2 leading-relaxed">
                                        {{ $category->description }}
                                    </p>
                                @endif
                            </div>

                            <span class="mt-4 inline-flex items-center gap-1.5 font-heading text-xs font-semibold uppercase tracking-wider text-[var(--fe-emerald-dk)]">
                                Browse
                                <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="fe-depth-card rounded-2xl p-12 text-center">
                <p class="font-heading text-sm text-[var(--fe-ink)]/55">No categories available yet.</p>
            </div>
        @endif
    </section>

    {{-- ================= FEATURED PRODUCTS ================= --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <p class="font-heading text-xs font-semibold uppercase tracking-[0.22em] text-[var(--fe-emerald-dk)] mb-1.5">
                    In Stock Now
                </p>
                <h2 class="font-display text-4xl sm:text-5xl">Featured Products</h2>
            </div>
            <a href="{{ route('products.index') }}"
                class="inline-flex items-center gap-1.5 font-heading text-sm font-semibold text-[var(--fe-emerald-dk)] hover:underline">
                Shop All Products
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>

        @php
            /** @var \Illuminate\Support\Collection<int,\App\Models\Product> $products */
            $products = $products ?? collect();
        @endphp

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse ($products as $product)
                <div class="fe-depth-card rounded-2xl overflow-hidden flex flex-col">
                    <a href="{{ route('products.show', $product) }}"
                        class="block relative aspect-square bg-[#EEF2F0] p-3 overflow-hidden group">
                        <div class="w-full h-full rounded-xl overflow-hidden bg-white shadow-inner">
                            <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/products/placeholder.jpg') }}"
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                    </a>

                    <div class="p-4 pt-2 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="font-heading text-[11px] uppercase tracking-wider text-[var(--fe-ink)]/50 mb-0.5">
                                {{ $product->category->name ?? 'General Gear' }}
                            </p>
                            <h3 class="font-heading font-semibold text-sm text-[var(--fe-ink)] truncate mb-3">
                                <a href="{{ route('products.show', $product) }}" class="hover:text-[var(--fe-emerald-dk)] transition">
                                    {{ $product->name }}
                                </a>
                            </h3>
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                            <span class="font-heading font-bold text-sm text-[var(--fe-ink)]">
                                Rs. {{ number_format($product->price, 2) }}
                            </span>
                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="px-3 py-1.5 rounded-lg bg-[var(--fe-ink)] text-white font-heading text-xs font-semibold hover:bg-[var(--fe-emerald)] transition shadow-sm">
                                    + Add
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full fe-depth-card rounded-2xl p-12 text-center">
                    <p class="font-heading text-sm text-[var(--fe-ink)]/55">
                        Featured products will appear here once passed from the controller.
                    </p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- ================= WHY FITELITE + ATHLETE PROOF ================= --}}
    <section id="about" class="bg-white border-y border-slate-200/80 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ([
                    ['num' => '01', 'title' => 'Verified Quality', 'desc' => 'Tested equipment built to hold up under regular training loads.'],
                    ['num' => '02', 'title' => 'Fast Delivery', 'desc' => 'Prompt dispatch across Pakistan with clear order updates.'],
                    ['num' => '03', 'title' => 'Secure Checkout', 'desc' => 'Protected payments and clean account management.'],
                    ['num' => '04', 'title' => 'Direct Support', 'desc' => 'Straightforward help with sizing, stock, and orders.'],
                ] as $pillar)
                    <div class="rounded-2xl bg-[#F7F9F8] border border-slate-200/90 p-6 shadow-[0_6px_18px_-10px_rgba(15,23,42,0.12)]">
                        <span class="inline-block font-display text-2xl text-[var(--fe-emerald-dk)] mb-2">{{ $pillar['num'] }}</span>
                        <h3 class="font-heading font-bold text-sm text-[var(--fe-ink)] mb-1.5">{{ $pillar['title'] }}</h3>
                        <p class="text-xs text-[var(--fe-ink)]/60 leading-relaxed">{{ $pillar['desc'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ([
                    ['name' => 'Ahmed Raza', 'role' => 'Powerlifter', 'quote' => 'Sturdy plates and accessories that hold up in a home setup.'],
                    ['name' => 'Sana Malik', 'role' => 'Yoga Instructor', 'quote' => 'Clean orders, reliable delivery, and gear that matches the listing.'],
                    ['name' => 'Bilal Khan', 'role' => 'Marathon Runner', 'quote' => 'Solid running and recovery essentials without inflated markups.'],
                ] as $review)
                    <div class="rounded-2xl bg-[#F7F9F8] border border-slate-200/90 p-6 flex flex-col justify-between shadow-[0_6px_18px_-10px_rgba(15,23,42,0.1)]">
                        <p class="text-sm text-[var(--fe-ink)]/75 leading-relaxed mb-5">“{{ $review['quote'] }}”</p>
                        <div class="flex items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($review['name']) }}&background=E4F6ED&color=0B7A4E"
                                alt="{{ $review['name'] }}" class="w-9 h-9 rounded-full">
                            <div>
                                <p class="font-heading font-semibold text-xs text-[var(--fe-ink)]">{{ $review['name'] }}</p>
                                <p class="text-[11px] text-[var(--fe-ink)]/50">{{ $review['role'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    {{-- ================= BOTTOM CTA SPLIT ================= --}}
    <section id="contact" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="rounded-3xl bg-[var(--fe-ink)] text-white p-8 sm:p-12 shadow-2xl border border-white/10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-3">
                    <p class="font-heading text-xs uppercase tracking-[0.25em] text-[var(--fe-emerald)]">
                        Ready for Your Next Session
                    </p>
                    <h2 class="font-display text-4xl sm:text-5xl leading-none">
                        Stock Your Gym or Training Bag Today
                    </h2>
                    <p class="text-white/65 text-sm sm:text-base max-w-xl">
                        Browse full categories or create an account to manage your orders faster.
                    </p>
                </div>
                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3 lg:items-end">
                    <a href="{{ route('products.index') }}"
                        class="fe-press-emerald w-full sm:w-auto lg:w-56 h-12 px-6 rounded-xl inline-flex items-center justify-center font-heading font-semibold text-sm text-white">
                        Browse Products
                    </a>
                    @guest
                        <a href="{{ route('register') }}"
                            class="w-full sm:w-auto lg:w-56 h-12 px-6 rounded-xl inline-flex items-center justify-center border border-white/20 bg-white/5 font-heading font-semibold text-sm hover:bg-white/10 transition">
                            Join FitElite
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>
<x-legal-modals />
</div>
@endsection