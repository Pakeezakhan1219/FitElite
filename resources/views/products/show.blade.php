@extends('layouts.customers')

@section('title', $product->name . ' | FitElite')

@section('content')
    @php
        $category = $product->category;
        $stock = (int) $product->stock;
        $reviews = $product->reviews;
        $reviewCount = $reviews->count();
        $averageRating = $reviewCount ? $reviews->avg('rating') : null;
        $sentimentCounts = $reviews->whereNotNull('sentiment')->countBy('sentiment');
        $analyzedCount = $sentimentCounts->sum();
    @endphp

    <div class="bg-[#f6f7f3] text-[#101914]">
        <div class="mx-auto max-w-7xl px-4 pb-12 sm:px-6 lg:px-8 lg:pb-16">
            <nav aria-label="Breadcrumb" class="py-5 sm:py-7">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-[#56645b]">
                    <li><a href="{{ route('products.index') }}" class="font-semibold text-emerald-800 underline-offset-4 hover:underline">Shop</a></li>
                    @if ($category)
                        <li aria-hidden="true">/</li>
                        <li><a href="{{ route('products.index', ['category' => $category->id]) }}" class="underline-offset-4 hover:underline">{{ $category->name }}</a></li>
                    @endif
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="break-words font-medium text-[#101914]">{{ $product->name }}</li>
                </ol>
            </nav>

            <section aria-labelledby="product-title" class="grid items-start gap-5 lg:grid-cols-2 lg:gap-8">
                <div class="group relative grid aspect-[4/3] min-w-0 place-items-center overflow-hidden rounded-3xl border border-[#dbe2d9] bg-[#edf2eb] p-5 [background-image:radial-gradient(ellipse_at_center,#fff,transparent_78%)] lg:aspect-square">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" fetchpriority="high"
                            class="absolute inset-0 h-full w-full object-contain p-5 motion-safe:transition-transform motion-safe:duration-500 motion-safe:ease-out motion-safe:group-hover:[transform:perspective(1200px)_rotateY(-4deg)_scale(1.035)] sm:p-8">
                    @else
                        <div class="flex flex-col items-center gap-3 text-sm text-[#56645b]">
                            <svg aria-hidden="true" class="h-11 w-11 text-emerald-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                                <rect x="3" y="3" width="18" height="18" rx="3" />
                                <path stroke-linejoin="round" d="m3 16 5-5 4 4 3-3 6 6" />
                                <circle cx="15" cy="8" r="1" />
                            </svg>
                            <span>Product image unavailable</span>
                        </div>
                    @endif
                </div>

                <div class="min-w-0 rounded-3xl border border-[#dbe2d9] bg-white p-5 sm:p-8 lg:p-10">
                    <span class="text-sm font-semibold text-emerald-800">{{ $category->name ?? 'Training gear' }}</span>
                    <h1 id="product-title" class="mt-2 break-words font-heading text-4xl font-bold leading-[1.03] tracking-tighter sm:text-5xl">{{ $product->name }}</h1>

                    <a href="#reviews" class="mt-4 inline-flex flex-wrap items-center gap-2 text-sm text-[#56645b] underline-offset-4 hover:underline">
                        @if ($reviewCount)
                            <span aria-hidden="true" class="text-amber-700">★</span>
                            <span>{{ number_format($averageRating, 1) }} / 5 · {{ $reviewCount }} {{ Str::plural('review', $reviewCount) }}</span>
                        @else
                            No reviews yet
                        @endif
                    </a>

                    <div class="mt-6 flex flex-wrap items-center gap-x-4 gap-y-2 border-y border-[#dbe2d9] py-5">
                        <p class="font-heading text-3xl font-bold tracking-tight tabular-nums">Rs. {{ number_format($product->price, 2) }}</p>
                        @if ($stock > 10)
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-950">In stock</span>
                        @elseif ($stock > 0)
                            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-900">Only {{ $stock }} left</span>
                        @else
                            <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-900">Sold out</span>
                        @endif
                    </div>

                    @if ($product->description)
                        <p class="mt-5 whitespace-pre-line break-words text-sm leading-7 text-[#425248] sm:text-base">{{ $product->description }}</p>
                    @endif

                    <div class="mt-6 grid gap-2 sm:grid-cols-[minmax(0,1fr)_auto]">
                        @if ($stock > 0)
                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="flex min-h-[48px] w-full items-center justify-center gap-3 rounded-lg bg-[#173c2b] px-4 text-sm font-bold text-white transition-colors hover:bg-[#25523a] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 motion-safe:active:scale-[0.99]">
                                    Add to cart <span aria-hidden="true">↗</span>
                                </button>
                            </form>
                        @else
                            <button type="button" disabled class="min-h-[48px] cursor-not-allowed rounded-lg bg-[#edf2eb] px-4 text-sm font-semibold text-[#56645b]">Sold out</button>
                        @endif

                        <form action="{{ route('wishlist.store', $product) }}" method="POST">
                            @csrf
                            <button type="submit" class="flex min-h-[48px] w-full items-center justify-center gap-2 rounded-lg border border-[#c4cfc7] px-4 text-sm font-semibold text-emerald-900 transition-colors hover:bg-emerald-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                <svg aria-hidden="true" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z" />
                                </svg>
                                Save to wishlist
                            </button>
                        </form>
                    </div>
                    <p class="mt-3 text-sm text-[#56645b]">Free shipping on orders over Rs. 5,000.</p>

                    <dl class="mt-6 space-y-2 border-t border-[#dbe2d9] pt-5 text-sm">
                        <div class="flex justify-between gap-4"><dt class="text-[#56645b]">SKU</dt><dd class="font-semibold tabular-nums">FE-{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-[#56645b]">Availability</dt><dd class="font-semibold">{{ max(0, $stock) }} {{ Str::plural('unit', max(0, $stock)) }}</dd></div>
                    </dl>
                </div>
            </section>

            <section id="reviews" aria-labelledby="reviews-title" class="mt-10 scroll-mt-24 border-t border-[#dbe2d9] pt-8 lg:mt-14">
                <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                    <h2 id="reviews-title" class="font-heading text-3xl font-bold tracking-tighter sm:text-4xl">Customer reviews</h2>
                    @if ($reviewCount)
                        <p class="text-sm text-[#56645b]">{{ number_format($averageRating, 1) }} / 5 from {{ $reviewCount }} {{ Str::plural('review', $reviewCount) }}</p>
                    @endif
                </div>

                @if ($analyzedCount)
                    <div class="mb-5 rounded-2xl border border-[#dbe2d9] bg-[#edf2eb] p-5">
                        <h3 class="font-heading text-lg font-bold">AI review sentiment</h3>
                        <p class="mt-1 text-sm text-[#56645b]">Based on {{ $analyzedCount }} analyzed {{ Str::plural('review', $analyzedCount) }}.</p>
                        <dl class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-4">
                            @foreach (['positive', 'mixed', 'negative', 'neutral'] as $sentiment)
                                @php($sentimentCount = $sentimentCounts->get($sentiment, 0))
                                <div class="rounded-xl bg-white p-3 sm:p-4">
                                    <dt class="text-sm font-medium capitalize text-[#56645b]">{{ $sentiment }}</dt>
                                    <dd class="mt-1 flex flex-wrap items-baseline gap-2">
                                        <span class="font-heading text-xl font-bold">{{ $sentimentCount }}</span>
                                        <span class="text-xs text-[#56645b]">{{ number_format($sentimentCount / $analyzedCount * 100, 1) }}%</span>
                                    </dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif

                @auth
                    <details class="mb-5 rounded-2xl border border-[#dbe2d9] bg-white p-5" @if ($errors->hasAny(['rating', 'review'])) open @endif>
                        <summary class="w-fit cursor-pointer font-heading font-bold text-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700">Write a review</summary>
                        <form action="{{ route('reviews.store', $product) }}" method="POST" class="mt-5 max-w-2xl space-y-4">
                            @csrf
                            <div>
                                <label for="rating" class="mb-2 block text-sm font-semibold">Rating</label>
                                <select id="rating" name="rating" required @error('rating') aria-invalid="true" aria-describedby="rating-error" @enderror
                                    class="min-h-[44px] w-full rounded-lg border border-[#c4cfc7] bg-[#f6f7f3] px-3 text-base focus:outline-none focus:ring-2 focus:ring-emerald-700">
                                    @for ($stars = 5; $stars >= 1; $stars--)
                                        <option value="{{ $stars }}" @selected((string) old('rating', 5) === (string) $stars)>{{ $stars }} {{ Str::plural('star', $stars) }}</option>
                                    @endfor
                                </select>
                                @error('rating')
                                    <p id="rating-error" class="mt-2 text-sm text-rose-700">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="review" class="mb-2 block text-sm font-semibold">Your review</label>
                                <textarea id="review" name="review" rows="4" maxlength="500" required @error('review') aria-invalid="true" aria-describedby="review-error" @enderror
                                    class="w-full rounded-lg border border-[#c4cfc7] bg-[#f6f7f3] p-3 text-base focus:outline-none focus:ring-2 focus:ring-emerald-700">{{ old('review') }}</textarea>
                                @error('review')
                                    <p id="review-error" class="mt-2 text-sm text-rose-700">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="min-h-[44px] rounded-lg bg-[#173c2b] px-4 text-sm font-bold text-white transition-colors hover:bg-[#25523a] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">Submit review</button>
                        </form>
                    </details>
                @endauth

                <div class="grid gap-3 sm:grid-cols-2">
                    @forelse ($reviews as $review)
                        <article class="min-w-0 rounded-2xl border border-[#dbe2d9] bg-white p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="break-words font-heading font-bold">{{ $review->user->name ?? 'FitElite customer' }}</h3>
                                    @if ($review->created_at)
                                        <time datetime="{{ $review->created_at->toDateString() }}" class="text-xs text-[#56645b]">{{ $review->created_at->diffForHumans() }}</time>
                                    @endif
                                </div>
                                <p class="rounded-full bg-amber-50 px-2.5 py-1 text-sm font-semibold text-amber-900"><span aria-hidden="true">★ </span>{{ $review->rating }} / 5</p>
                            </div>
                            <p class="mt-3 whitespace-pre-line break-words text-sm leading-6 text-[#425248]">{{ $review->review }}</p>

                            @auth
                                @if (auth()->id() == $review->user_id)
                                    <form action="{{ route('reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Delete this review?')" class="mt-3">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded px-1 py-2 text-sm font-semibold text-rose-700 underline-offset-4 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-700">Delete review</button>
                                    </form>
                                @endif
                            @endauth
                        </article>
                    @empty
                        <div class="rounded-2xl border border-[#dbe2d9] bg-white p-5 sm:col-span-2">
                            <p class="text-sm text-[#56645b]">No reviews yet. Be the first to share your experience.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <x-product-recommendations :recommended-products="$recommendedProducts ?? collect()" />
        </div>
    </div>
@endsection
