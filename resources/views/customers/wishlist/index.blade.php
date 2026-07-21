@extends('layouts.customers')

@section('title', 'Your Wishlist')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-bold">Your Wishlist</h1>
                <p class="text-sm text-[var(--fe-ink)]/50 mt-1">Products you've saved for later.</p>
            </div>
            <span class="text-sm text-[var(--fe-ink)]/50 font-heading hidden sm:block">
                {{ $wishlistItems->count() }} {{ Str::plural('item', $wishlistItems->count()) }}
            </span>
        </div>


        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

            @forelse ($wishlistItems as $item)
                <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden group">
                    <div class="relative aspect-square bg-[var(--fe-cloud)] overflow-hidden">

                        <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/products/placeholder.jpg') }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                            alt="{{ $item->name }}">
                        <form action="{{ route('wishlist.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" onclick="return confirm('Remove this item from your wishlist?')"
                                class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center shadow hover:bg-white transition">

                                <svg class="w-5 h-5 text-[var(--fe-red)]" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 21s-6.716-4.35-9.428-8.06C.29 9.94 1.02 6.2 4.11 4.86c2.1-.9 4.4-.2 5.89 1.6C11.5 4.66 13.8 3.96 15.9 4.86c3.09 1.34 3.82 5.08 1.54 8.08C18.716 16.65 12 21 12 21z" />
                                </svg>

                            </button>
                        </form>

                    </div>

                    <div class="p-4">
                        <p class="text-xs uppercase tracking-wide text-[var(--fe-ink)]/40 mb-1">
                            {{ $item->category->name ?? '' }}
                        </p>

                        <h3 class="font-heading font-semibold text-sm truncate mb-2">
                            {{ $item->name }}
                        </h3>

                        <div class="flex items-center justify-between">
                            <span class="font-heading font-bold">
                                Rs. {{ number_format($item->price, 2) }}
                            </span>

                            <a href="{{ route('products.show', $item) }}"
                                class="text-xs text-[var(--fe-emerald-dk)] hover:underline">
                                View
                            </a>
                        </div>
                    </div>

                </div>

            @empty
                {{-- Always renders for now since there's no wishlist data source yet. --}}
                <div
                    class="flex flex-col items-center justify-center text-center py-20 bg-white rounded-2xl border border-[var(--fe-line)]">
                    <div class="w-20 h-20 rounded-2xl bg-red-50 flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-[var(--fe-red)]" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4.318 6.318a4.5 4.5 0 010-6.364m0 6.364L12 14l7.682-7.682a4.5 4.5 0 10-6.364-6.364L12 1.272l-1.318-1.318a4.5 4.5 0 00-6.364 6.364z" />
                        </svg>
                    </div>
                    <h2 class="font-heading text-xl font-semibold mb-2">Your wishlist is empty</h2>
                    <p class="text-sm text-[var(--fe-ink)]/50 mb-6 max-w-sm">Tap the heart icon on any product to save it
                        here for later.</p>
                    <a href="{{ route('products.index') }}"
                        class="inline-flex items-center gap-2 px-6 h-12 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
                        Browse Products
                    </a>
                </div>
            @endforelse



        </div>
    @endsection
