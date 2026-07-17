<div class="relative overflow-hidden h-[420px]">

    @if($category->image)
        <img
            src="{{ asset('storage/' . $category->image) }}"
            alt="{{ $category->name }}"
            class="absolute inset-0 w-full h-full object-cover"
        >
    @endif

    <div
        class="absolute inset-0"
        style="background: linear-gradient(rgba(0,0,0,.65), rgba(0,0,0,.55));"
    ></div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 h-full flex flex-col justify-center">

        <nav class="text-sm text-white/60 mb-4 font-heading">
            <a href="{{ route('categories.index') }}" class="hover:text-white transition">
                Categories
            </a>
            <span class="mx-2">/</span>
            <span class="text-white">{{ $category->name }}</span>
        </nav>

        <h1 class="font-display text-5xl sm:text-6xl text-white tracking-wide mb-3">
            {{ strtoupper($category->name) }}
        </h1>

        @if($category->description)
            <p class="text-white/80 max-w-2xl">
                {{ $category->description }}
            </p>
        @endif

        <p class="text-white/60 text-sm mt-4 font-heading">
            {{ $products->total() }}
            {{ Str::plural('product', $products->total()) }}
        </p>

    </div>

    <div
        class="absolute bottom-0 left-0 h-1.5 w-full"
        style="background: linear-gradient(90deg, var(--fe-emerald), var(--fe-blue)); clip-path: polygon(0 0,100% 0,97% 100%,0 100%);"
    ></div>

</div>