@extends('layouts.customers')

@section('title', 'Shop by Category')

@section('content')

{{-- ================= PAGE HEADER ================= --}}
<section class="bg-[var(--fe-ink)] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
        <p class="font-heading text-xs uppercase tracking-[0.3em] text-[var(--fe-emerald)] mb-3">
            Browse
        </p>

        <h1 class="font-display text-5xl sm:text-6xl mb-4">
            Shop by Category
        </h1>

        <p class="text-white/50 text-sm sm:text-base max-w-lg mx-auto">
            Find exactly what you need, from strength training essentials to recovery gear.
        </p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

    @php
        $categoryList = $categories ?? collect();
    @endphp

    @if($categoryList->count())

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach ($categoryList as $category)

                <a
                    href="{{ route('products.index', ['category' => $category->id]) }}"
                    class="group relative h-72 rounded-2xl overflow-hidden shadow-lg"
                >

                    {{-- Category Image --}}
                    @if($category->image)

                        <img
                            src="{{ asset('storage/'.$category->image) }}"
                            alt="{{ $category->name }}"
                            class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-500"
                        >

                    @else

                        <div class="absolute inset-0 bg-gradient-to-br from-[var(--fe-charcoal)] to-[var(--fe-ink)]"></div>

                    @endif

                    {{-- Dark Overlay --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-black/20"></div>

                    {{-- Hover Accent --}}
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-10 transition fe-speedcut"></div>

                    {{-- Content --}}
                    <div class="relative h-full flex flex-col justify-end p-6">

                        @if(isset($category->products_count))
                            <span class="inline-flex w-fit px-3 py-1 rounded-full bg-white/20 backdrop-blur text-white text-xs font-heading mb-3">
                                {{ $category->products_count }}
                                {{ Str::plural('product', $category->products_count) }}
                            </span>
                        @endif

                        <h2 class="text-3xl font-heading font-bold text-white mb-2">
                            {{ $category->name }}
                        </h2>

                        @if($category->description)
                            <p class="text-white/70 text-sm line-clamp-2 mb-4">
                                {{ $category->description }}
                            </p>
                        @endif

                        <span class="inline-flex items-center gap-2 text-[var(--fe-emerald)] font-heading text-sm group-hover:gap-4 transition-all">
                            Shop Now

                            <svg
                                class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"
                                />
                            </svg>

                        </span>

                    </div>

                </a>

            @endforeach

        </div>

    @else

        <div class="flex flex-col items-center justify-center text-center py-24 bg-white rounded-2xl border border-[var(--fe-line)]">

            <div class="w-20 h-20 rounded-2xl bg-[var(--fe-cloud)] flex items-center justify-center mb-6">

                <svg
                    class="w-10 h-10 text-[var(--fe-ink)]/30"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.5"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 6h16M4 12h16M4 18h7"
                    />
                </svg>

            </div>

            <h2 class="font-heading text-xl font-semibold mb-2">
                No categories yet
            </h2>

            <p class="text-sm text-[var(--fe-ink)]/50 mb-6 max-w-sm">
                Check back soon — we're setting up the catalog.
            </p>

            <a
                href="{{ route('products.index') }}"
                class="inline-flex items-center gap-2 px-6 h-11 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition"
            >
                Browse All Products
            </a>

        </div>

    @endif

</div>

@endsection