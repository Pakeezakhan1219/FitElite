{{--
    ================================================================
    No customer-facing CategoryController exists yet — only App\Http\Controllers\Admin\CategoryController.
    This view expects:
      $categories — Category::withCount('products')->get() (or similar), so each card can
                     show how many products it holds. Falls back gracefully if 'products_count'
                     isn't present (just hides the count instead of erroring).
    Route name 'customer.categories.index' is assumed — adjust once routes/web.php is set.
    ================================================================
--}}
@extends('layouts.customers')

@section('title', 'Shop by Category')

@section('content')

    {{-- ================= PAGE HEADER ================= --}}
    <section class="bg-[var(--fe-ink)] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
            <p class="font-heading text-xs uppercase tracking-[0.3em] text-[var(--fe-emerald)] mb-3">Browse</p>
            <h1 class="font-display text-5xl sm:text-6xl mb-4">Shop by Category</h1>
            <p class="text-white/50 text-sm sm:text-base max-w-lg mx-auto">Find exactly what you need, from strength training essentials to recovery gear.</p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

        @php
            /** @var \Illuminate\Support\Collection<int,\App\Models\Category> $categoryList */
            $categoryList = $categories ?? collect();
        @endphp

        @if($categoryList->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($categoryList as $category)
                    <a href="{{ route('products.index', ['category' => $category->id]) }}"
                       class="group relative h-64 rounded-2xl overflow-hidden bg-gradient-to-br from-[var(--fe-charcoal)] to-[var(--fe-ink)] flex flex-col justify-end p-6">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                        {{-- Signature accent on hover --}}
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-10 transition-opacity duration-300 fe-speedcut"></div>

                        <div class="relative">
                            @if(isset($category->products_count))
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-heading font-medium bg-white/15 text-white mb-3">
                                    {{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}
                                </span>
                            @endif
                            <h3 class="font-heading font-semibold text-white text-xl mb-1">{{ $category->name }}</h3>
                            @if($category->description)
                                <p class="text-xs text-white/50 line-clamp-1 mb-2">{{ $category->description }}</p>
                            @endif
                            <span class="inline-flex items-center gap-1.5 text-xs font-heading text-[var(--fe-emerald)] group-hover:gap-2.5 transition-all">
                                Shop now
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            {{-- ================= EMPTY STATE ================= --}}
            <div class="flex flex-col items-center justify-center text-center py-24 bg-white rounded-2xl border border-[var(--fe-line)]">
                <div class="w-20 h-20 rounded-2xl bg-[var(--fe-cloud)] flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-[var(--fe-ink)]/30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                </div>
                <h2 class="font-heading text-xl font-semibold mb-2">No categories yet</h2>
                <p class="text-sm text-[var(--fe-ink)]/50 mb-6 max-w-sm">Check back soon — we're setting up the catalog.</p>
                <a href="{{ route('customer.products.index') }}"
                   class="inline-flex items-center gap-2 px-6 h-11 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
                    Browse All Products
                </a>
            </div>
        @endif
    </div>
@endsection
