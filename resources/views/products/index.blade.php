{{--
    ================================================================
    App\Http\Controllers\Customer\ProductController is currently an empty stub
    (no index() method exists yet). This view expects, once that's built:
      $products    — paginated Product::with('category')->paginate(12) (or similar,
                      filtered/sorted per request('search'), request('category'), request('sort'))
      $categories  — Category::all(), for the filter sidebar
    Until then this page will throw an undefined-variable error if rendered directly —
    it needs a controller passing at least an empty paginator to avoid that.
    ================================================================
--}}
@extends('layouts.customers')

@section('title', 'Shop All Products')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{ mobileFilters: false }">

        {{-- ================= PAGE HEADING ================= --}}
        <div class="mb-8">
            <h1 class="font-heading text-2xl sm:text-3xl font-bold">Shop All Products</h1>
            <p class="text-sm text-[var(--fe-ink)]/50 mt-1">{{ $products->total() ?? 0 }} products available</p>
        </div>

        {{-- ================= SEARCH + SORT BAR ================= --}}
        <form method="GET" action="{{ route('products.index') }}"
            class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 mb-8">
            <div
                class="flex-1 flex items-center gap-2 bg-white border border-[var(--fe-line)] rounded-xl px-4 h-12 focus-within:ring-2 focus-within:ring-[var(--fe-emerald)] transition">
                <svg class="w-5 h-5 text-[var(--fe-ink)]/40 shrink-0" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products…"
                    class="bg-transparent outline-none text-sm w-full">
            </div>

            <select name="sort" onchange="this.form.submit()"
                class="h-12 px-4 rounded-xl border border-[var(--fe-line)] outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm bg-white">
                <option value="" {{ request('sort') == '' ? 'selected' : '' }}>Sort: Newest</option>
                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low
                </option>
                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name: A–Z</option>
            </select>

            @if (request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif

            <button type="button" @click="mobileFilters = true"
                class="lg:hidden flex items-center justify-center gap-2 h-12 px-4 rounded-xl border border-[var(--fe-line)] font-heading text-sm bg-white">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M6 8h12M9 12h6m-4 4h2" />
                </svg>
                Filters
            </button>
        </form>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            {{-- ================= CATEGORY SIDEBAR (desktop) ================= --}}
            <aside class="hidden lg:block lg:col-span-1">
                <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-5 sticky top-28">
                    <h2 class="font-heading font-semibold text-sm mb-4">Categories</h2>
                    <div class="space-y-1">
                        <a href="{{ route('products.index') }}"
                            class="block px-3 py-2 rounded-lg text-sm font-heading {{ !request('category') ? 'bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)] font-medium' : 'text-[var(--fe-ink)]/60 hover:bg-[var(--fe-cloud)]' }}">
                            All Products
                        </a>
                        @foreach ($categories ?? [] as $category)
                            <a href="{{ route('products.index', ['category' => $category->id]) }}"
                                class="block px-3 py-2 rounded-lg text-sm font-heading {{ request('category') == $category->id ? 'bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)] font-medium' : 'text-[var(--fe-ink)]/60 hover:bg-[var(--fe-cloud)]' }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>

            {{-- ================= MOBILE FILTER DRAWER ================= --}}
            <div x-show="mobileFilters" x-cloak class="fixed inset-0 z-50 lg:hidden">
                <div class="absolute inset-0 bg-black/50" @click="mobileFilters = false"></div>
                <div x-show="mobileFilters" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    class="absolute right-0 inset-y-0 w-80 bg-white p-6 overflow-y-auto">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="font-heading font-semibold">Categories</h2>
                        <button @click="mobileFilters = false" class="p-2 rounded-lg hover:bg-[var(--fe-cloud)]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="space-y-1">
                        <a href="{{ route('products.index') }}"
                            class="block px-3 py-2.5 rounded-lg text-sm font-heading {{ !request('category') ? 'bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)] font-medium' : 'text-[var(--fe-ink)]/60' }}">All
                            Products</a>
                        @foreach ($categories ?? [] as $category)
                            <a href="{{ route('products.index', ['category' => $category->id]) }}"
                                class="block px-3 py-2.5 rounded-lg text-sm font-heading {{ request('category') == $category->id ? 'bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)] font-medium' : 'text-[var(--fe-ink)]/60' }}">{{ $category->name }}</a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- ================= PRODUCT GRID ================= --}}
            <div class="lg:col-span-3">
                @php
                    /** @var \Illuminate\Support\Collection<int,\App\Models\Product> $productList */
                    $productList = $products ?? collect();
                @endphp

                @if ($productList->count())
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-5">
                        @foreach ($productList as $product)
                            <div
                                class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden group">
                                <a href="{{ route('products.show', $product) }}"
                                    class="block relative aspect-square bg-[var(--fe-cloud)] overflow-hidden">
                                    <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/products/placeholder.jpg') }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                        alt="{{ $product->name }}">

                                    {{-- Stock badge --}}
                                    @if ($product->stock <= 0)
                                        <span
                                            class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-heading font-semibold bg-[var(--fe-red)] text-white">Out
                                            of Stock</span>
                                    @elseif($product->stock <= 5)
                                        <span
                                            class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-heading font-semibold bg-[var(--fe-amber)] text-white">Low
                                            Stock</span>
                                    @endif

                                    {{-- Wishlist heart --}}
                                    <form action="{{ route('wishlist.store', $product) }}" method="POST"
                                        class="absolute top-3 right-3 z-10">
                                        @csrf

                                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                                        <button type="submit"
                                            class="w-10 h-10 rounded-full bg-white/90 backdrop-blur flex items-center justify-center shadow-lg hover:bg-white hover:scale-110 transition duration-200">

                                            <svg class="w-5 h-5 text-[var(--fe-red)]" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M4.318 6.318a4.5 4.5 0 010-6.364C5.808-1.536 8.108-.836 9.598.964L12 3.272l2.402-2.308c1.49-1.8 3.79-2.5 5.28-1.01a4.5 4.5 0 010 6.364L12 21 4.318 6.318z" />
                                            </svg>

                                        </button>
                                    </form>

                                    {{-- Quick view --}}
                                    <span class="absolute inset-x-3 bottom-3 opacity-0 group-hover:opacity-100 transition">
                                        <span
                                            class="block text-center py-2 rounded-lg bg-[var(--fe-ink)]/90 text-white text-xs font-heading font-medium backdrop-blur">
                                            Quick View
                                        </span>
                                    </span>
                                </a>
                                <div class="p-4">
                                    <p class="text-xs text-[var(--fe-ink)]/40 font-heading uppercase tracking-wide mb-1">
                                        {{ $product->category->name ?? '' }}</p>
                                    <a href="{{ route('products.show', $product) }}">
                                        <h3
                                            class="font-heading font-semibold text-sm mb-1.5 truncate hover:text-[var(--fe-emerald-dk)] transition">
                                            {{ $product->name }}</h3>
                                    </a>
                                    
                                    {{-- reviews --}}
                                    @php
                                        $avgRating = round($product->reviews->avg('rating') ?? 0);
                                    @endphp

                                    <div class="flex items-center gap-0.5 mb-2">

                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="w-3 h-3 {{ $i <= $avgRating ? 'text-yellow-400' : 'text-[var(--fe-line)]' }}"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                            </svg>
                                        @endfor

                                        <span class="text-[10px] text-[var(--fe-ink)]/50 ml-1">

                                            @if ($product->reviews->count())
                                                {{ number_format($product->reviews->avg('rating'), 1) }}
                                                ({{ $product->reviews->count() }})
                                            @else
                                                No reviews
                                            @endif

                                        </span>

                                    </div>

                                    <div class="flex items-center justify-between">
                                        <span class="font-heading font-bold">Rs.
                                            {{ number_format($product->price, 2) }}</span>
                                        <form action="{{ route('cart.add', $product) }}" method="POST">
                                            @csrf
                                            <button type="submit" @if ($product->stock <= 0) disabled @endif
                                                class="w-9 h-9 rounded-lg flex items-center justify-center transition {{ $product->stock <= 0 ? 'bg-[var(--fe-cloud)] text-[var(--fe-ink)]/30 cursor-not-allowed' : 'bg-[var(--fe-emerald)] text-white hover:bg-[var(--fe-emerald-dk)]' }}">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 4v16m8-8H4" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- ================= PAGINATION ================= --}}
                    @if (method_exists($productList, 'links'))
                        <div class="mt-10">
                            {{ $productList->links() }}
                        </div>
                    @endif
                @else
                    {{-- ================= EMPTY STATE ================= --}}
                    <div
                        class="flex flex-col items-center justify-center text-center py-24 bg-white rounded-2xl border border-[var(--fe-line)]">
                        <div class="w-20 h-20 rounded-2xl bg-[var(--fe-cloud)] flex items-center justify-center mb-6">
                            <svg class="w-10 h-10 text-[var(--fe-ink)]/30" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                            </svg>
                        </div>
                        <h2 class="font-heading text-xl font-semibold mb-2">No products found</h2>
                        <p class="text-sm text-[var(--fe-ink)]/50 mb-6 max-w-sm">Try adjusting your search or browsing a
                            different category.</p>
                        <a href="{{ route('products.index') }}"
                            class="inline-flex items-center gap-2 px-6 h-11 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
                            Clear Filters
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
