@extends('layouts.customers')

@section('title', 'Shop Training Gear | FitElite')

@section('content')
    @php
        $productList = $products ?? collect();
        $resultCount = method_exists($productList, 'total') ? $productList->total() : $productList->count();
        $categoryId = is_scalar(request('category')) ? (string) request('category') : '';
        $search = is_string(request('search')) ? request('search') : '';
        $sort = is_string(request('sort')) ? request('sort') : '';
        $preservedFilters = array_filter(['search' => $search, 'sort' => $sort], fn ($value) => $value !== '');
    @endphp

    <div class="bg-[#f6f7f3] text-[#101914]">
        <section aria-labelledby="shop-title"
            class="border-b border-emerald-950/10 bg-[#0b1912] text-white [background-image:radial-gradient(ellipse_at_top_right,#2c6346,transparent_65%)]">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
                <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-2 text-sm text-emerald-100">
                    <a href="{{ route('home') }}" class="underline-offset-4 hover:underline">Home</a>
                    <span aria-hidden="true" class="text-emerald-200/60">/</span>
                    <span aria-current="page">Shop</span>
                </nav>
                <h1 id="shop-title" class="font-heading text-5xl font-bold leading-none tracking-tighter sm:text-6xl lg:text-7xl">
                    Shop <span class="text-[#a8f4b4]">training gear.</span>
                </h1>
                <p class="mt-4 max-w-lg text-sm leading-relaxed text-emerald-50/85 sm:text-base">
                    Explore strength equipment, sportswear, and accessories for your next session.
                </p>
            </div>
        </section>

        <div class="mx-auto grid max-w-7xl gap-6 px-4 py-8 sm:px-6 lg:grid-cols-[12rem_minmax(0,1fr)] lg:gap-8 lg:px-8 lg:py-12">
            <aside aria-labelledby="shop-categories" class="lg:sticky lg:top-28 lg:self-start">
                <div class="rounded-2xl border border-[#dbe2d9] bg-white p-4 lg:p-5">
                    <h2 id="shop-categories" class="mb-3 font-heading text-lg font-bold tracking-tight">Categories</h2>
                    <nav aria-labelledby="shop-categories" class="flex flex-wrap gap-2 lg:flex-col lg:gap-1">
                        <a href="{{ route('products.index', $preservedFilters) }}"
                            @if ($categoryId === '') aria-current="page" @endif
                            class="rounded-lg border border-[#dbe2d9] px-3 py-2 text-sm font-medium transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 lg:border-transparent {{ $categoryId === '' ? 'bg-emerald-100 text-emerald-950' : 'text-[#425248] hover:bg-[#edf2eb] hover:text-emerald-950' }}">
                            All products
                        </a>

                        @foreach ($categories ?? [] as $category)
                            <a href="{{ route('products.index', $preservedFilters + ['category' => $category->id]) }}"
                                @if ($categoryId === (string) $category->id) aria-current="page" @endif
                                class="rounded-lg border border-[#dbe2d9] px-3 py-2 text-sm font-medium transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 lg:border-transparent {{ $categoryId === (string) $category->id ? 'bg-emerald-100 text-emerald-950' : 'text-[#425248] hover:bg-[#edf2eb] hover:text-emerald-950' }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            </aside>

            <section aria-labelledby="shop-results" class="min-w-0">
                <form method="GET" action="{{ route('products.index') }}"
                    class="grid gap-2 rounded-2xl border border-[#dbe2d9] bg-white p-3 sm:grid-cols-[minmax(0,1fr)_auto_auto]">
                    @if ($categoryId !== '')
                        <input type="hidden" name="category" value="{{ $categoryId }}">
                    @endif

                    <label class="flex min-w-0 items-center gap-2 rounded-lg border border-[#dbe2d9] bg-[#f6f7f3] px-3 focus-within:ring-2 focus-within:ring-emerald-700">
                        <span class="sr-only">Search products</span>
                        <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-[#52645a]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="10.5" cy="10.5" r="6.5" />
                            <path stroke-linecap="round" d="m16 16 4.5 4.5" />
                        </svg>
                        <input type="search" name="search" value="{{ $search }}" placeholder="Search products…"
                            class="h-11 w-full min-w-0 bg-transparent text-sm outline-none placeholder:text-[#56645b]">
                    </label>

                    <label>
                        <span class="sr-only">Sort products</span>
                        <select name="sort"
                            class="h-11 w-full rounded-lg border border-[#dbe2d9] bg-[#f6f7f3] px-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-700">
                            <option value="" @selected($sort === '')>Newest first</option>
                            <option value="price_asc" @selected($sort === 'price_asc')>Price: low to high</option>
                            <option value="price_desc" @selected($sort === 'price_desc')>Price: high to low</option>
                            <option value="name_asc" @selected($sort === 'name_asc')>Name: A–Z</option>
                        </select>
                    </label>

                    <button type="submit"
                        class="min-h-[44px] rounded-lg bg-[#173c2b] px-5 text-sm font-semibold text-white transition-colors hover:bg-[#25523a] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                        Apply
                    </button>
                </form>

                <div class="mb-4 mt-6 flex flex-wrap items-baseline justify-between gap-2">
                    <h2 id="shop-results" class="font-heading text-2xl font-bold tracking-tight">Products</h2>
                    <p class="text-sm text-[#56645b]">{{ number_format($resultCount) }} {{ Str::plural('result', $resultCount) }}</p>
                </div>

                @if ($productList->count())
                    <div class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 xl:gap-5">
                        @foreach ($productList as $product)
                            @php
                                $reviewCount = $product->reviews->count();
                                $rating = $reviewCount ? $product->reviews->avg('rating') : null;
                            @endphp

                            <article class="group flex min-w-0 flex-col rounded-2xl border border-[#dbe2d9] bg-white shadow-sm motion-safe:transition motion-safe:duration-300 motion-safe:ease-out motion-safe:hover:[transform:perspective(900px)_translateY(-5px)_rotateX(3deg)] hover:shadow-lg focus-within:shadow-lg">
                                <div class="relative m-1.5 sm:m-2">
                                    <a href="{{ route('products.show', $product) }}" aria-label="View {{ $product->name }}"
                                        class="relative grid aspect-[4/3] place-items-center overflow-hidden rounded-xl bg-[#edf2eb] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="" loading="lazy" decoding="async"
                                                class="absolute inset-0 h-full w-full object-contain motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-105">
                                        @else
                                            <svg aria-hidden="true" class="h-9 w-9 text-emerald-900/35" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <rect x="3" y="3" width="18" height="18" rx="3" />
                                                <path stroke-linejoin="round" d="m3 16 5-5 4 4 3-3 6 6" />
                                                <circle cx="15" cy="8" r="1" />
                                            </svg>
                                        @endif
                                    </a>

                                    <form action="{{ route('wishlist.store', $product) }}" method="POST" class="absolute right-1.5 top-1.5 sm:right-2 sm:top-2">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" aria-label="Add {{ $product->name }} to wishlist"
                                            class="grid h-10 w-10 place-items-center rounded-full border border-[#dbe2d9] bg-white text-emerald-950 shadow-sm transition-colors hover:bg-emerald-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                            <svg aria-hidden="true" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>

                                <div class="flex flex-1 flex-col px-3 pb-3 pt-2 sm:px-4 sm:pb-4">
                                    <p class="mb-1 break-words text-xs text-[#56645b]">{{ $product->category->name ?? 'Training gear' }}</p>
                                    <h3 class="break-words font-heading text-sm font-bold leading-tight tracking-tight sm:text-lg">
                                        <a href="{{ route('products.show', $product) }}"
                                            class="hover:text-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                            {{ $product->name }}
                                        </a>
                                    </h3>

                                    <div class="mb-3 mt-2 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-[#56645b]">
                                        @if ($reviewCount)
                                            <span class="inline-flex items-center gap-1">
                                                <span aria-hidden="true" class="text-amber-700">★</span>
                                                <span>{{ number_format($rating, 1) }}<span class="sr-only"> out of 5</span> ({{ $reviewCount }}<span class="sr-only"> {{ Str::plural('review', $reviewCount) }}</span>)</span>
                                            </span>
                                        @else
                                            <span>No reviews</span>
                                        @endif
                                        @if ($product->stock > 0 && $product->stock <= 5)
                                            <span class="rounded bg-amber-50 px-1.5 py-0.5 font-medium text-amber-900">Low stock</span>
                                        @endif
                                    </div>

                                    <div class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-[#dbe2d9] pt-3">
                                        <strong class="font-heading text-sm tabular-nums sm:text-base">Rs. {{ number_format($product->price, 2) }}</strong>
                                        @if ($product->stock > 0)
                                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                                @csrf
                                                <button type="submit" aria-label="Add {{ $product->name }} to cart"
                                                    class="min-h-[40px] rounded-lg bg-[#e1f4e4] px-3 text-xs font-bold text-emerald-950 transition-colors hover:bg-[#a8f4b4] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                                    + Add
                                                </button>
                                            </form>
                                        @else
                                            <span class="rounded bg-rose-50 px-2 py-1 text-xs font-medium text-rose-900">Sold out</span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if (method_exists($productList, 'links'))
                        <div class="mt-8">
                            {{ $productList->links() }}
                        </div>
                    @endif
                @else
                    <div class="rounded-2xl border border-[#dbe2d9] bg-white px-5 py-14 text-center">
                        <h3 class="font-heading text-2xl font-bold tracking-tight">No products found</h3>
                        <p class="mx-auto mt-2 max-w-sm text-sm text-[#56645b]">Try a different search or browse all categories.</p>
                        @if ($categoryId !== '' || $search !== '' || $sort !== '')
                            <a href="{{ route('products.index') }}"
                                class="mt-5 inline-flex min-h-[44px] items-center rounded-lg bg-[#173c2b] px-4 text-sm font-semibold text-white transition-colors hover:bg-[#25523a]">
                                Clear filters
                            </a>
                        @endif
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
