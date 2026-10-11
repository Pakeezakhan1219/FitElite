
@if(isset($recommendedProducts) && $recommendedProducts->isNotEmpty())
    <section class="mt-10 mb-8">
        {{-- Section heading --}}
        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
            <div>
                <div class="mb-2 flex items-center gap-2">
                    <span class="h-1 w-8 rounded-full bg-emerald-500"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-600">
                        Picked for you
                    </span>
                </div>

                <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">
                    Recommended <span class="text-emerald-600">for You</span>
                </h2>

                <p class="mt-2 max-w-xl text-sm leading-6 text-gray-500">
                    Discover fitness essentials selected from your interests.
                </p>
            </div>

            <span class="rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                {{ $recommendedProducts->count() }} recommendations
            </span>
        </div>

        {{-- Product grid --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($recommendedProducts as $product)
                <article
                    class="group flex h-full flex-col overflow-hidden rounded-2xl border border-gray-200/80 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-900/5"
                >
                    {{-- Image --}}
                    <a
                        href="{{ route('products.show', $product->id) }}"
                        class="relative block overflow-hidden bg-gray-50"
                    >
                        <div class="flex h-52 items-center justify-center p-4 sm:h-56">
                            @if($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="h-full w-full object-contain transition duration-500 group-hover:scale-105"
                                    loading="lazy"
                                >
                            @else
                                <div class="flex h-full w-full items-center justify-center rounded-xl bg-gray-100 text-sm text-gray-400">
                                    Image unavailable
                                </div>
                            @endif
                        </div>

                        <span class="absolute left-3 top-3 rounded-full border border-emerald-100 bg-white/95 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-700 shadow-sm">
                            For you
                        </span>
                    </a>

                    {{-- Product details --}}
                    <div class="flex flex-1 flex-col p-4">
                        <h3 class="line-clamp-2 min-h-12 text-sm font-bold leading-6 text-gray-900 transition group-hover:text-emerald-700">
                            <a href="{{ route('products.show', $product->id) }}">
                                {{ $product->name }}
                            </a>
                        </h3>

                        <div class="mt-2 flex flex-1 items-end">
                            <p class="text-lg font-extrabold tracking-tight text-gray-900">
                                <span class="mr-1 text-xs font-semibold text-gray-500">Rs.</span>{{ number_format($product->price, 2) }}
                            </p>
                        </div>

                        <a
                            href="{{ route('products.show', $product->id) }}"
                            class="mt-4 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition duration-200 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                        >
                            View Product
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                class="h-4 w-4 transition-transform group-hover:translate-x-1"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
