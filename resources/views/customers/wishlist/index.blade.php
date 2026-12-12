@extends('layouts.customers')

@section('title', 'Your Wishlist | FitElite')

@section('content')
    @php
        $savedItems = $wishlistItems ?? collect();
        $savedCount = $savedItems->count();
    @endphp

    <div class="bg-[#f6f7f3] text-[#101914]">
        <section aria-labelledby="wishlist-title"
            class="bg-[#0b1912] text-white [background-image:radial-gradient(ellipse_at_top_right,#2c6346,transparent_65%)]">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-100 underline-offset-4 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-200">
                    <span aria-hidden="true">←</span> Back to the shop
                </a>
                <h1 id="wishlist-title" class="mt-5 font-heading text-5xl font-bold leading-none tracking-tighter sm:text-6xl">
                    Your <span class="text-[#a8f4b4]">wishlist.</span>
                </h1>
                <p class="mt-3 text-sm text-emerald-50/90 sm:text-base">Gear you’ve saved for later.</p>
            </div>
        </section>

        <section aria-labelledby="saved-gear-title" class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
            <div class="mb-5 flex flex-wrap items-baseline justify-between gap-2">
                <h2 id="saved-gear-title" class="font-heading text-2xl font-bold tracking-tight sm:text-3xl">Saved gear</h2>
                <p class="text-sm text-[#56645b]">{{ number_format($savedCount) }} {{ Str::plural('item', $savedCount) }}</p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3 xl:grid-cols-4 xl:gap-5">
                @forelse ($savedItems as $item)
                    <article class="group flex min-w-0 flex-col rounded-2xl border border-[#dbe2d9] bg-white shadow-sm hover:shadow-lg focus-within:shadow-lg motion-safe:transition motion-safe:duration-300 motion-safe:ease-out motion-safe:hover:[transform:perspective(900px)_translateY(-5px)_rotateX(3deg)]">
                        <div class="relative m-1.5 sm:m-2">
                            <a href="{{ route('products.show', $item) }}" aria-label="View {{ $item->name }}"
                                class="relative grid aspect-[4/3] place-items-center overflow-hidden rounded-xl bg-[#edf2eb] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                @if ($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="" loading="lazy" decoding="async"
                                        class="absolute inset-0 h-full w-full object-contain motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-105">
                                @else
                                    <svg aria-hidden="true" class="h-9 w-9 text-emerald-900/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <rect x="3" y="3" width="18" height="18" rx="3" />
                                        <path stroke-linejoin="round" d="m3 16 5-5 4 4 3-3 6 6" />
                                        <circle cx="15" cy="8" r="1" />
                                    </svg>
                                @endif
                            </a>

                            <form action="{{ route('wishlist.destroy', $item) }}" method="POST"
                                onsubmit="return confirm('Remove this item from your wishlist?')" class="absolute right-1.5 top-1.5 sm:right-2 sm:top-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="Remove {{ $item->name }} from wishlist" title="Remove from wishlist"
                                    class="grid h-11 w-11 place-items-center rounded-full border border-[#dbe2d9] bg-white text-rose-700 shadow-sm transition-colors hover:bg-rose-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                    <svg aria-hidden="true" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 21.23 4.22 13.45a5.5 5.5 0 0 1 7.78-7.78 5.5 5.5 0 0 1 7.78 7.78L12 21.23Z" />
                                    </svg>
                                </button>
                            </form>
                        </div>

                        <div class="flex flex-1 flex-col px-3 pb-3 pt-2 sm:px-4 sm:pb-4">
                            <p class="mb-1 break-words text-xs text-[#56645b]">{{ $item->category->name ?? 'Training gear' }}</p>
                            <h3 class="break-words font-heading text-sm font-bold leading-tight tracking-tight sm:text-lg">
                                <a href="{{ route('products.show', $item) }}" class="hover:text-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                    {{ $item->name }}
                                </a>
                            </h3>
                            <div class="mt-auto pt-4">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-[#dbe2d9] pt-3">
                                    <strong class="font-heading text-sm tabular-nums sm:text-base">Rs. {{ number_format($item->price, 2) }}</strong>
                                    <a href="{{ route('products.show', $item) }}" aria-label="View {{ $item->name }}"
                                        class="inline-flex min-h-[40px] items-center gap-1 rounded-lg bg-[#e1f4e4] px-3 text-xs font-bold text-emerald-950 transition-colors hover:bg-[#a8f4b4] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                        View <span aria-hidden="true">↗</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-[#dbe2d9] bg-white px-5 py-14 text-center sm:py-20">
                        <div class="mx-auto mb-4 grid h-14 w-14 place-items-center rounded-2xl bg-[#e1f4e4] text-emerald-900">
                            <svg aria-hidden="true" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z" />
                            </svg>
                        </div>
                        <h3 class="font-heading text-2xl font-bold tracking-tight">Your wishlist is empty</h3>
                        <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-[#56645b]">Tap the heart on a product to save it here.</p>
                        <a href="{{ route('products.index') }}" class="mt-5 inline-flex min-h-[44px] items-center gap-2 rounded-lg bg-[#173c2b] px-4 text-sm font-semibold text-white transition-colors hover:bg-[#25523a] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                            Browse products <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
