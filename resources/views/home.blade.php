@extends('layouts.customers')

@section('title', 'FitElite — Premium Fitness & Sports Gear')

@section('content')

    {{-- ================= HERO ================= --}}
    <section class="relative bg-[var(--fe-ink)] text-white overflow-hidden">
        {{-- signature speed-cut accent, used once here at the hero --}}
        <div class="fe-speedcut absolute inset-y-0 right-0 w-1/2 opacity-[0.08] hidden lg:block"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28 relative">
            <div class="max-w-2xl">
                <p class="font-heading text-xs uppercase tracking-[0.3em] text-[var(--fe-emerald)] mb-5">Train Harder. Go
                    Further.</p>
                <h1 class="font-display text-6xl sm:text-7xl lg:text-8xl leading-[0.95] mb-6">
                    GEAR UP FOR YOUR <span class="text-[var(--fe-emerald)]">NEXT PR</span>
                </h1>
                <p class="text-white/60 text-base sm:text-lg leading-relaxed mb-8 max-w-lg">
                    Premium fitness and sports equipment built for people who train with intent. From the first rep to race
                    day, FitElite has you covered.
                </p>

                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <a href="{{ route('products.index') }}"
                        class="flex items-center justify-center gap-2 px-7 h-14 rounded-xl bg-[var(--fe-emerald)] text-white font-heading font-semibold hover:bg-[var(--fe-emerald-dk)] transition w-full sm:w-auto">
                        Shop Now
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>

                    @guest
                        <a href="{{ route('register') }}"
                            class="flex items-center justify-center gap-2 px-7 h-14 rounded-xl border border-white/20 font-heading font-semibold hover:bg-white/5 transition w-full sm:w-auto">
                            Create Account
                        </a>
                        <a href="{{ route('login') }}" class="font-heading text-sm text-white/50 hover:text-white transition">
                            Already a member? Log in
                        </a>
                    @else
                        {{-- Using Breeze's confirmed 'dashboard' route name (see welcome.blade.php) --}}
                        <a href="{{ route('customers.dashboard') }}"
                            class="flex items-center justify-center gap-2 px-7 h-14 rounded-xl border border-white/20 font-heading font-semibold hover:bg-white/5 transition w-full sm:w-auto">
                            Go to Dashboard
                        </a>
                    @endguest
                </div>
            </div>
        </div>

        {{-- ================= TRUST / STATS STRIP ================= --}}
        <div class="border-t border-white/10 bg-black/20">
            <div
                class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-2 sm:grid-cols-4 gap-6 text-center sm:text-left">
                <div>
                    <p class="font-display text-4xl text-[var(--fe-emerald)]">10K+</p>
                    <p class="text-xs text-white/40 font-heading uppercase tracking-wide mt-1">Athletes Served</p>
                </div>
                <div>
                    <p class="font-display text-4xl text-[var(--fe-emerald)]">500+</p>
                    <p class="text-xs text-white/40 font-heading uppercase tracking-wide mt-1">Premium Products</p>
                </div>
                <div>
                    <p class="font-display text-4xl text-[var(--fe-emerald)]">4.8/5</p>
                    <p class="text-xs text-white/40 font-heading uppercase tracking-wide mt-1">Average Rating</p>
                </div>
                <div>
                    <p class="font-display text-4xl text-[var(--fe-emerald)]">24/7</p>
                    <p class="text-xs text-white/40 font-heading uppercase tracking-wide mt-1">Support</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= FEATURED CATEGORIES ================= --}}
    {{-- ================= FEATURED CATEGORIES ================= --}}
    <section id="categories" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">

        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="font-heading text-xs uppercase tracking-[0.2em] text-[var(--fe-emerald-dk)] mb-2">
                    Browse
                </p>
                <h2 class="font-display text-4xl sm:text-5xl">
                    Shop by Category
                </h2>
            </div>

            <a href="{{ route('products.index') }}"
                class="hidden sm:flex items-center gap-1.5 font-heading text-sm text-[var(--fe-emerald-dk)] hover:underline">
                View All
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>

        @php
            $categories = $categories ?? collect();
        @endphp

        @if ($categories->count())
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->id]) }}"
                        class="group relative h-64 rounded-2xl overflow-hidden shadow-lg">

                        @if ($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                                class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-[var(--fe-charcoal)] to-[var(--fe-ink)]">
                            </div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>

                        <div class="relative h-full flex flex-col justify-end p-6">

                            @if (isset($category->products_count))
                                <span
                                    class="inline-flex w-fit px-3 py-1 rounded-full bg-white/20 backdrop-blur text-white text-xs font-heading mb-3">
                                    {{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}
                                </span>
                            @endif

                            <h3 class="font-heading font-bold text-white text-xl mb-2">
                                {{ $category->name }}
                            </h3>

                            @if ($category->description)
                                <p class="text-white/70 text-sm line-clamp-2 mb-3">
                                    {{ $category->description }}
                                </p>
                            @endif

                            <span
                                class="inline-flex items-center gap-2 text-[var(--fe-emerald)] text-sm font-heading group-hover:gap-4 transition-all">
                                Shop Now
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </span>

                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-16 bg-white rounded-2xl border border-[var(--fe-line)]">
                <p class="text-[var(--fe-ink)]/50 font-heading text-sm">
                    No categories available yet.
                </p>
            </div>
        @endif

    </section>

    {{-- ================= PROMO BANNER ================= --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div class="relative rounded-3xl overflow-hidden bg-[var(--fe-emerald)] px-8 sm:px-16 py-14 sm:py-20 text-center">
            <div class="fe-speedcut absolute inset-0 opacity-10"></div>
            <p class="relative font-heading text-xs uppercase tracking-[0.3em] text-white/70 mb-3">Limited Time</p>
            <h2 class="relative font-display text-4xl sm:text-6xl text-white mb-4">Free Shipping Over Rs. 5,000</h2>
            <p class="relative text-white/80 text-sm sm:text-base max-w-lg mx-auto mb-8">No code needed — discount applies
                automatically at checkout on qualifying orders.</p>
            <a href="{{ route('products.index') }}"
                class="relative inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-[var(--fe-ink)] text-white font-heading font-semibold hover:bg-[var(--fe-charcoal)] transition">
                Shop the Sale
            </a>
        </div>
    </section>

    {{-- ================= FEATURED PRODUCTS ================= --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="font-heading text-xs uppercase tracking-[0.2em] text-[var(--fe-emerald-dk)] mb-2">Handpicked</p>
                <h2 class="font-display text-4xl sm:text-5xl">Featured Products</h2>
            </div>
            <a href="{{ route('products.index') }}"
                class="hidden sm:flex items-center gap-1.5 font-heading text-sm text-[var(--fe-emerald-dk)] hover:underline">
                View all <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>

        @php
            /** @var \Illuminate\Support\Collection<int,\App\Models\Product> $Products */
            $products = $products ?? collect();
        @endphp
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse ($products as $product)
                <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden group">
                    <a href="{{ route('products.show', $product) }}"
                        class="block relative aspect-square bg-[var(--fe-cloud)] overflow-hidden">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/products/placeholder.jpg') }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                            alt="{{ $product->name }}">
                        {{-- Wishlist heart — future feature, not yet wired to backend --}}
                        <button type="button"
                            class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center hover:bg-white transition">
                            <svg class="w-5 h-5 text-[var(--fe-ink)]/40" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4.318 6.318a4.5 4.5 0 010-6.364m0 6.364L12 14l7.682-7.682a4.5 4.5 0 10-6.364-6.364L12 1.272l-1.318-1.318a4.5 4.5 0 00-6.364 6.364z" />
                            </svg>
                        </button>
                    </a>
                    <div class="p-4">
                        <p class="text-xs text-[var(--fe-ink)]/40 font-heading uppercase tracking-wide mb-1">
                            {{ $product->category->name ?? '' }}</p>
                        <h3 class="font-heading font-semibold text-sm mb-2 truncate">{{ $product->name }}</h3>
                        <div class="flex items-center justify-between">
                            <span class="font-heading font-bold">Rs. {{ number_format($product->price, 2) }}</span>
                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-9 h-9 rounded-lg bg-[var(--fe-emerald)] text-white flex items-center justify-center hover:bg-[var(--fe-emerald-dk)] transition">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-[var(--fe-line)]">
                    <p class="text-[var(--fe-ink)]/40 font-heading text-sm">Featured products will appear here once passed
                        from a controller (e.g. Product::latest()->take(8)->get()).</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- ================= WHY CHOOSE FITELITE ================= --}}
    <section id="about" class="bg-[var(--fe-cloud)] py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-14">
                <p class="font-heading text-xs uppercase tracking-[0.2em] text-[var(--fe-emerald-dk)] mb-2">Why FitElite
                </p>
                <h2 class="font-display text-4xl sm:text-5xl">Built for Serious Training</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([['icon' => 'M5 13l4 4L19 7', 'title' => 'Verified Quality', 'desc' => 'Every product is tested for durability before it reaches you.'], ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Fast Delivery', 'desc' => 'Nationwide shipping with real-time order tracking.'], ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Secure Checkout', 'desc' => 'Your payment and personal data are always protected.'], ['icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z', 'title' => 'Expert Support', 'desc' => 'Real people ready to help you pick the right gear.']] as $feature)
                    <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-6">
                        <div class="w-12 h-12 rounded-xl bg-[var(--fe-emerald-100)] flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feature['icon'] }}" />
                            </svg>
                        </div>
                        <h3 class="font-heading font-semibold mb-1.5">{{ $feature['title'] }}</h3>
                        <p class="text-sm text-[var(--fe-ink)]/50 leading-relaxed">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= FITNESS MOTIVATION ================= --}}
    <section class="bg-[var(--fe-ink)] text-white py-20 relative overflow-hidden">
        <div class="fe-speedcut absolute inset-y-0 left-0 w-1/3 opacity-[0.06] hidden lg:block"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative">
            <svg class="w-10 h-10 text-[var(--fe-emerald)] mx-auto mb-6" fill="currentColor" viewBox="0 0 24 24">
                <path
                    d="M7.17 6A5.17 5.17 0 002 11.17V18h6.83v-6.83H4.66a2.5 2.5 0 012.5-2.5V6zm10 0A5.17 5.17 0 0012 11.17V18h6.83v-6.83h-4.17a2.5 2.5 0 012.5-2.5V6z" />
            </svg>
            <p class="font-display text-3xl sm:text-5xl leading-tight mb-6">
                "Discipline is choosing between what you want now and what you want most."
            </p>
            <p class="font-heading text-sm text-white/40 uppercase tracking-widest">The FitElite Standard</p>
        </div>
    </section>

    {{-- ================= TESTIMONIALS ================= --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center max-w-xl mx-auto mb-14">
            <p class="font-heading text-xs uppercase tracking-[0.2em] text-[var(--fe-emerald-dk)] mb-2">Community</p>
            <h2 class="font-display text-4xl sm:text-5xl">What Athletes Say</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ([['name' => 'Ahmed Raza', 'role' => 'Powerlifter', 'text' => 'The equipment quality is unmatched. My home gym has never felt more complete.'], ['name' => 'Sana Malik', 'role' => 'Yoga Instructor', 'text' => 'Fast delivery and everything arrives exactly as described. My go-to store now.'], ['name' => 'Bilal Khan', 'role' => 'Marathon Runner', 'text' => 'Great range of gear for endurance training. Customer support was genuinely helpful.']] as $review)
                <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-6">
                    <div class="flex gap-0.5 mb-4">
                        @for ($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4 text-[var(--fe-amber)]" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                            </svg>
                        @endfor
                    </div>
                    <p class="text-sm text-[var(--fe-ink)]/70 leading-relaxed mb-5">"{{ $review['text'] }}"</p>
                    <div class="flex items-center gap-3">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($review['name']) }}&background=E4F6ED&color=0B7A4E"
                            class="w-10 h-10 rounded-full" alt="{{ $review['name'] }}">
                        <div>
                            <p class="font-heading font-medium text-sm">{{ $review['name'] }}</p>
                            <p class="text-xs text-[var(--fe-ink)]/40">{{ $review['role'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= FINAL CTA ================= --}}
    <section id="contact" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div
            class="rounded-3xl bg-gradient-to-br from-[var(--fe-charcoal)] to-[var(--fe-ink)] px-8 sm:px-16 py-16 text-center text-white">
            <h2 class="font-display text-4xl sm:text-5xl mb-4">Ready to Train Like an Elite?</h2>
            <p class="text-white/50 max-w-md mx-auto mb-8">Join thousands of athletes who trust FitElite for their training
                gear.</p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('products.index') }}"
                    class="w-full sm:w-auto px-7 h-14 flex items-center justify-center rounded-xl bg-[var(--fe-emerald)] font-heading font-semibold hover:bg-[var(--fe-emerald-dk)] transition">
                    Browse Products
                </a>
                @guest
                    <a href="{{ route('register') }}"
                        class="w-full sm:w-auto px-7 h-14 flex items-center justify-center rounded-xl border border-white/20 font-heading font-semibold hover:bg-white/5 transition">
                        Join FitElite
                    </a>
                @endguest
            </div>
        </div>
    </section>

@endsection
