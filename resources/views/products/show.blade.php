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
                    class="w-full max-w-md mx-auto aspect-square rounded-2xl overflow-hidden bg-[var(--fe-cloud)] border border-[var(--fe-line)] mb-4">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/products/placeholder.jpg') }}"
                        class="w-full h-full object-cover" alt="{{ $product->name }}">
                </div>
              
            </div>

            {{-- ================= DETAILS ================= --}}
            <div x-data="{ quantity: 1 }">
                <p class="font-heading text-xs uppercase tracking-wide text-[var(--fe-emerald-dk)] mb-2">
                    {{ $product->category->name ?? 'Uncategorized' }}</p>
                <h1 class="font-display text-4xl sm:text-4xl mb-4">{{ $product->name }}</h1>

                {{-- Rating placeholder --}}
            
                @php
                    $reviewCount = $product->reviews->count();
                    $averageRating = $reviewCount > 0 ? $product->reviews->avg('rating') : 0;
                @endphp

                <div class="flex items-center gap-2 mb-5">
                    <div class="flex items-center gap-0.5">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= round($averageRating) ? 'text-yellow-400' : 'text-gray-300' }}"
                                fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path
                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                            </svg>
                        @endfor
                    </div>

                    @if ($reviewCount > 0)
                        <span class="text-xs text-[var(--fe-ink)]/60">
                            {{ number_format($averageRating, 1) }}/5
                            ({{ $reviewCount }}
                            {{ \Illuminate\Support\Str::plural('review', $reviewCount) }})
                        </span>
                    @else
                        <span class="text-xs text-[var(--fe-ink)]/40">
                            No reviews yet
                        </span>
                    @endif
                </div>
               

                <p class="font-display text-3xl mb-1">Rs. {{ number_format($product->price, 2) }}</p>

                {{-- Stock status --}}
                @if ($product->stock > 10)
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-heading font-medium bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)] mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-emerald)]"></span> In Stock
                    </span>
                @elseif($product->stock > 0)
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-heading font-medium bg-amber-50 text-[var(--fe-amber)] mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-amber)]"></span> Only {{ $product->stock }} left
                    </span>
                @else
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-heading font-medium bg-red-50 text-[var(--fe-red)] mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-red)]"></span> Out of Stock
                    </span>
                @endif

                <p class="text-sm text-[var(--fe-ink)]/60 leading-relaxed mb-4">{{ $product->description }}</p>

                {{-- Quantity selector + Add to Cart --}}
                <form action="{{ route('cart.add', $product) }}" method="POST" class="flex items-center gap-3 mb-2">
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
                        class="w-12 h-12 mb-2 shrink-0 rounded-xl border border-[var(--fe-line)] flex items-center justify-center hover:bg-[var(--fe-cloud)] transition">
                        <svg class="w-5 h-5 text-[var(--fe-ink)]/50" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4.318 6.318a4.5 4.5 0 010-6.364m0 6.364L12 14l7.682-7.682a4.5 4.5 0 10-6.364-6.364L12 1.272l-1.318-1.318a4.5 4.5 0 00-6.364 6.364z" />
                        </svg>
                    </button>
                </form>

               <p class="text-xs text-[var(--fe-ink)]/40 mb-3">Free shipping on orders over Rs. 5,000.</p>

                {{-- Specifications --}}
                <div class="border-t border-[var(--fe-line)] mb-1 pt-6">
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
                <hr>
            </div>
        </div>


        {{-- ================= REVIEWS ================= --}}
        <div x-data="{ showReviewForm: false }">

            <section class="mb-16">

                <div class="flex items-center justify-between mb-6">

                    <div>
                        <h2 class="font-heading text-xl font-semibold">
                            Customer Reviews
                        </h2>


                        @php
                            $reviewCount = $product->reviews->count();
                            $averageRating = $reviewCount > 0 ? $product->reviews->avg('rating') : 0;
                        @endphp

                        <div class="flex items-center gap-2 mt-1">
                            <div class="text-yellow-500 text-lg">
                                @for ($i = 1; $i <= 5; $i++)
                                    {{ $i <= round($averageRating) ? '★' : '☆' }}
                                @endfor
                            </div>

                            <span class="text-sm text-gray-500">
                                {{ number_format($averageRating, 1) }}/5
                                ({{ $reviewCount }} {{ \Illuminate\Support\Str::plural('review', $reviewCount) }})
                            </span>
                        </div>

                    </div>

                    @auth
                        <button type="button" @click="showReviewForm = !showReviewForm"
                            class="px-4 h-10 inline-flex items-center rounded-xl border border-[var(--fe-line)] font-heading text-sm hover:bg-[var(--fe-cloud)] transition">

                            <span x-text="showReviewForm ? 'Cancel' : 'Write a Review'"></span>

                        </button>
                    @endauth

                </div>

                @php
                    $analyzedReviews = $product->reviews->whereNotNull('sentiment');
                    $sentimentCounts = $analyzedReviews->countBy('sentiment');
                    $analyzedCount = $analyzedReviews->count();
                @endphp

                @if ($analyzedCount > 0)
                    <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-6 mb-6">
                        <h3 class="font-heading text-lg font-semibold mb-2">
                            AI Review Sentiment Summary
                        </h3>

                        <p class="text-sm text-gray-500 mb-4">
                            Based on {{ $analyzedCount }} analyzed review{{ $analyzedCount === 1 ? '' : 's' }}.
                        </p>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            @foreach ([
            'positive' => ['Positive', 'text-green-700', 'bg-green-50'],
            'mixed' => ['Mixed', 'text-amber-700', 'bg-amber-50'],
            'negative' => ['Negative', 'text-red-700', 'bg-red-50'],
            'neutral' => ['Neutral', 'text-gray-700', 'bg-gray-100'],
        ] as $key => $details)
                                <div class="rounded-xl p-4 {{ $details[2] }}">
                                    <p class="text-sm {{ $details[1] }}">{{ $details[0] }}</p>
                                    <p class="text-2xl font-semibold {{ $details[1] }}">
                                        {{ $sentimentCounts->get($key, 0) }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ number_format(($sentimentCounts->get($key, 0) / $analyzedCount) * 100, 1) }}%
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @forelse($product->reviews as $review)

                    <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-6 mb-5">

                        <div class="flex justify-between items-start">

                            <div>

                                <h4 class="font-heading font-semibold">
                                    {{ $review->user->name }}
                                </h4>

                                <p class="text-xs text-gray-500">
                                    {{ $review->created_at->diffForHumans() }}
                                </p>

                            </div>

                            <div class="flex items-center gap-4">

                                <div class="text-yellow-500 text-lg">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $review->rating)
                                            ★
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                </div>

                                @auth
                                    @if (auth()->id() == $review->user_id)
                                        <form action="{{ route('reviews.destroy', $review) }}" method="POST"
                                            onsubmit="return confirm('Delete this review?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="text-red-600 hover:text-red-700">

                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">

                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7H5M10 11v6M14 11v6M6 7l1 13a2 2 0 002 2h6a2 2 0 002-2l1-13M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3" />

                                                </svg>

                                            </button>

                                        </form>
                                    @endif
                                @endauth

                            </div>

                        </div>

                        <p class="mt-4 text-gray-600 leading-relaxed">
                            {{ $review->review }}
                        </p>

                    </div>

                @empty

                    <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-8 text-center">

                        <div class="text-5xl mb-3">
                            ⭐⭐⭐⭐⭐
                        </div>

                        <p class="text-gray-500">
                            No reviews yet — be the first to review this product.
                        </p>

                    </div>

                @endforelse

            </section>

            @auth

                <section id="review-form" x-show="showReviewForm" x-transition style="display:none;" class="mb-16">

                    <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-8">

                        <h2 class="font-heading text-xl font-semibold mb-6">
                            Write a Review
                        </h2>

                        <form action="{{ route('reviews.store', $product) }}" method="POST">

                            @csrf

                            <div class="mb-5">

                                <label class="block mb-2 font-medium">
                                    Rating
                                </label>

                                <select name="rating" class="w-full rounded-xl border border-gray-300 px-4 py-3">

                                    @for ($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}">
                                            {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                                        </option>
                                    @endfor

                                </select>

                            </div>

                            <div class="mb-5">

                                <label class="block mb-2 font-medium">
                                    Review
                                </label>

                                <textarea name="review" rows="5" class="w-full rounded-xl border border-gray-300 px-4 py-3"
                                    placeholder="Tell us about your experience..." required></textarea>

                            </div>

                            <button type="submit"
                                class="px-6 py-3 rounded-xl bg-[var(--fe-emerald)] text-white hover:bg-[var(--fe-emerald-dk)] transition">

                                Submit Review

                            </button>

                        </form>

                    </div>

                </section>

            @endauth

        </div>


        {{-- ================= ML PRODUCT RECOMMENDATIONS ================= --}}
        <div class="mt-10 w-full min-w-0">
            <x-product-recommendations :recommended-products="$recommendedProducts ?? collect()" />
        </div>
    </div>
@endsection
