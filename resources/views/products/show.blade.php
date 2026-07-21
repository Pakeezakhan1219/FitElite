{{--
    ================================================================
    App\Http\Controllers\Customer\ProductController is currently an empty stub
    (no show() method exists yet). This view expects $product (with 'category' loaded)
    and optionally $relatedProducts once that controller is built.

    Also note: CartController@add hardcodes quantity => 1 and ignores request input,
    so the quantity selector below is UI-only until that controller reads
    $request->quantity. I've still built the full selector per your spec.
    ================================================================
--}}
@extends('layouts.customers')

@section('title', $product->name)

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- ================= BREADCRUMB ================= --}}
        <a href="{{ route('products.index') }}"
            class="inline-flex items-center gap-1.5 text-sm text-[var(--fe-ink)]/50 hover:text-[var(--fe-ink)] transition mb-6">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Products
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-16">

            {{-- ================= GALLERY ================= --}}
            {{-- Product model only stores a single image column, so this renders one image
             with a repeated thumbnail strip as a placeholder for a future multi-image gallery. --}}
            <div x-data="{ active: 0 }">
                <div
                    class="aspect-square rounded-2xl overflow-hidden bg-[var(--fe-cloud)] border border-[var(--fe-line)] mb-4">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/products/placeholder.jpg') }}"
                        class="w-full h-full object-cover" alt="{{ $product->name }}">
                </div>
                <div class="grid grid-cols-4 gap-3">
                    @for ($i = 0; $i < 4; $i++)
                        <button @click="active = {{ $i }}"
                            :class="active === {{ $i }} ? 'ring-2 ring-[var(--fe-emerald)]' :
                                'ring-1 ring-[var(--fe-line)]'"
                            class="aspect-square rounded-xl overflow-hidden bg-[var(--fe-cloud)] transition">
                            <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/products/placeholder.jpg') }}"
                                class="w-full h-full object-cover" alt="{{ $product->name }} thumbnail">
                        </button>
                    @endfor
                </div>
            </div>

            {{-- ================= DETAILS ================= --}}
            <div x-data="{ quantity: 1 }">
                <p class="font-heading text-xs uppercase tracking-wide text-[var(--fe-emerald-dk)] mb-2">
                    {{ $product->category->name ?? 'Uncategorized' }}</p>
                <h1 class="font-display text-4xl sm:text-5xl mb-4">{{ $product->name }}</h1>

                {{-- Rating placeholder --}}
                <div class="flex items-center gap-2 mb-5">
                    <div class="flex items-center gap-0.5">
                        @for ($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4 text-[var(--fe-line)]" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                            </svg>
                        @endfor
                    </div>
                    <span class="text-xs text-[var(--fe-ink)]/40">No reviews yet</span>
                </div>

                <p class="font-display text-4xl mb-2">Rs. {{ number_format($product->price, 2) }}</p>

                {{-- Stock status --}}
                @if ($product->stock > 10)
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-heading font-medium bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)] mb-6">
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-emerald)]"></span> In Stock
                    </span>
                @elseif($product->stock > 0)
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-heading font-medium bg-amber-50 text-[var(--fe-amber)] mb-6">
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-amber)]"></span> Only {{ $product->stock }} left
                    </span>
                @else
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-heading font-medium bg-red-50 text-[var(--fe-red)] mb-6">
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-red)]"></span> Out of Stock
                    </span>
                @endif

                <p class="text-sm text-[var(--fe-ink)]/60 leading-relaxed mb-8">{{ $product->description }}</p>

                {{-- Quantity selector + Add to Cart --}}
                <form action="{{ route('cart.add', $product) }}" method="POST" class="flex items-center gap-3 mb-4">
                    @csrf
                    <div class="flex items-center border border-[var(--fe-line)] rounded-xl overflow-hidden shrink-0">
                        <button type="button" @click="if (quantity > 1) quantity--"
                            class="w-12 h-12 flex items-center justify-center text-[var(--fe-ink)]/50 hover:bg-[var(--fe-cloud)] transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" />
                            </svg>
                        </button>
                        <input type="number" name="quantity" min="1" max="{{ $product->stock }}" x-model="quantity"
                            class="w-14 h-12 text-center outline-none text-sm font-heading [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                        <button type="button" @click="if (quantity < {{ $product->stock }}) quantity++"
                            class="w-12 h-12 flex items-center justify-center text-[var(--fe-ink)]/50 hover:bg-[var(--fe-cloud)] transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>
                    </div>

                    <button type="submit" @if ($product->stock <= 0) disabled @endif
                        class="flex-1 h-12 flex items-center justify-center gap-2 rounded-xl font-heading text-sm font-semibold transition
                               {{ $product->stock <= 0 ? 'bg-[var(--fe-cloud)] text-[var(--fe-ink)]/30 cursor-not-allowed' : 'bg-[var(--fe-emerald)] text-white hover:bg-[var(--fe-emerald-dk)]' }}">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Add to Cart
                    </button>
                </form>

                {{-- Wishlist heart --}}
                <form action="{{ route('wishlist.store', $product) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-12 h-12 shrink-0 rounded-xl border border-[var(--fe-line)] flex items-center justify-center hover:bg-[var(--fe-cloud)] transition">
                        <svg class="w-5 h-5 text-[var(--fe-ink)]/50" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4.318 6.318a4.5 4.5 0 010-6.364m0 6.364L12 14l7.682-7.682a4.5 4.5 0 10-6.364-6.364L12 1.272l-1.318-1.318a4.5 4.5 0 00-6.364 6.364z" />
                        </svg>
                    </button>
                </form>

                <p class="text-xs text-[var(--fe-ink)]/40 mb-8">Free shipping on orders over Rs. 5,000.</p>

                {{-- Specifications --}}
                <div class="border-t border-[var(--fe-line)] pt-6">
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-[var(--fe-ink)]/50">Category</dt>
                            <dd class="font-medium">{{ $product->category->name ?? 'Uncategorized' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[var(--fe-ink)]/50">SKU</dt>
                            <dd class="font-medium">FE-{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[var(--fe-ink)]/50">Availability</dt>
                            <dd class="font-medium">{{ $product->stock }} units</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        {{-- ================= REVIEWS (PLACEHOLDER — no reviews table/relation yet) ================= --}}
        <section class="mb-16">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-heading text-xl font-semibold">Customer Reviews</h2>
                <button type="button"
                    class="px-4 h-10 rounded-xl border border-[var(--fe-line)] font-heading text-sm hover:bg-[var(--fe-cloud)] transition">
                    Write a Review
                </button>
            </div>

            <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-8 text-center">
                <div class="flex items-center justify-center gap-1 mb-3">
                    @for ($i = 0; $i < 5; $i++)
                        <svg class="w-6 h-6 text-[var(--fe-line)]" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                        </svg>
                    @endfor
                </div>
                <p class="text-sm text-[var(--fe-ink)]/50 mb-1">No reviews yet — be the first to review this product.</p>
                {{-- Future: sentiment badge from AI analysis would render here, e.g. --}}
                {{-- <span class="inline-flex px-2.5 py-1 rounded-full text-xs bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)]">92% Positive</span> --}}
            </div>
        </section>

        {{-- ================= RELATED PRODUCTS ================= --}}
        @php
            /** @var \Illuminate\Support\Collection<int,\App\Models\Product> $related */
            $related = $relatedProducts ?? collect();
        @endphp
        @if ($related->count())
            <section>
                <h2 class="font-heading text-xl font-semibold mb-6">You May Also Like</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
                    @foreach ($related as $item)
                        <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden group">
                            <a href="{{ route('customer.products.show', $item) }}"
                                class="block relative aspect-square bg-[var(--fe-cloud)] overflow-hidden">
                                <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/products/placeholder.jpg') }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                    alt="{{ $item->name }}">
                            </a>
                            <div class="p-4">
                                <h3 class="font-heading font-semibold text-sm mb-1.5 truncate">{{ $item->name }}</h3>
                                <span class="font-heading font-bold text-sm">Rs.
                                    {{ number_format($item->price, 2) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
