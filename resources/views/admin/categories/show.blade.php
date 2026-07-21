@extends('layouts.admin')

@section('title', $category->name)
@section('page-title', $category->name)
@section('page-subtitle', 'Category details and the products assigned to it.')

@section('page-actions')
    <a href="{{ route('admin.categories.edit', $category) }}"
        class="flex items-center gap-2 px-4 h-11 rounded-xl border border-[var(--fe-line)] font-heading text-sm hover:bg-[var(--fe-cloud)] transition">
        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
        </svg>
        Edit
    </a>
    <a href="{{ route('admin.categories.index') }}"
        class="flex items-center gap-2 px-4 h-11 rounded-xl bg-[var(--fe-ink)] text-white font-heading text-sm hover:bg-[var(--fe-charcoal)] transition">
        Back to Categories
    </a>
@endsection

@section('content')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ================= CATEGORY DETAILS ================= --}}
        {{-- ================= CATEGORY DETAILS ================= --}}
        <div class="lg:col-span-1 bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden h-fit">

            {{-- Category Image --}}
            @if ($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                    class="w-full h-60 object-cover">
            @else
                <div class="w-full h-60 bg-[var(--fe-cloud)] flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            @endif

            <div class="p-6">

                <p class="font-heading text-[11px] uppercase tracking-widest text-[var(--fe-ink)]/40 mb-1">
                    Category Name
                </p>

                <h2 class="font-heading font-bold text-2xl text-[var(--fe-ink)] mb-5">
                    {{ $category->name }}
                </h2>

                <p class="font-heading text-[11px] uppercase tracking-widest text-[var(--fe-ink)]/40 mb-2">
                    Description
                </p>

                <p class="text-sm leading-7 text-[var(--fe-ink)]/70 mb-6">
                    {{ $category->description ?? 'No description added.' }}
                </p>

                <div class="grid grid-cols-2 gap-4 border-t border-[var(--fe-line)] pt-5">

                    <div>
                        <p class="font-heading text-[11px] uppercase tracking-widest text-[var(--fe-ink)]/40">
                            Created
                        </p>

                        <p class="font-medium mt-1">
                            {{ $category->created_at?->format('M d, Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="font-heading text-[11px] uppercase tracking-widest text-[var(--fe-ink)]/40">
                            Updated
                        </p>

                        <p class="font-medium mt-1">
                            {{ $category->updated_at?->format('M d, Y') }}
                        </p>
                    </div>

                </div>

                <div class="mt-6 flex items-center justify-between">

                    <span
                        class="px-3 py-1 rounded-full bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)] text-xs font-heading">
                        {{ $category->products->count() }} Products
                    </span>

                </div>

                <button type="button" x-data
                    @click="$dispatch('open-delete-modal', { id: {{ $category->id }}, name: @js($category->name) })"
                    class="w-full mt-6 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-[var(--fe-red)] font-heading hover:bg-red-100 transition">
                    Delete Category
                </button>

            </div>

        </div>

        {{-- ================= PRODUCTS IN THIS CATEGORY ================= --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-[var(--fe-line)]">
                <h2 class="font-heading font-semibold">Products in this category</h2>
            </div>
            <div class="divide-y divide-[var(--fe-line)]">
                {{-- @forelse($category->products as $product) --}}
                @if (method_exists($category, 'products') && $category->products->count())
                    @foreach ($category->products as $product)
                        <div class="flex items-center gap-4 px-6 py-4">
                            <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/products/placeholder.jpg') }}"
                                class="w-12 h-12 rounded-lg object-cover bg-[var(--fe-cloud)]" alt="{{ $product->name }}">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-heading font-medium truncate">{{ $product->name }}</p>
                                <p class="text-xs text-[var(--fe-ink)]/50">Rs. {{ number_format($product->price, 2) }}
                                    &middot; {{ $product->stock }} in stock</p>
                            </div>
                            <a href="{{ route('admin.products.show', $product) }}"
                                class="text-sm font-heading text-[var(--fe-emerald-dk)] hover:underline shrink-0">View</a>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-14 px-6">
                        <p class="text-[var(--fe-ink)]/50 font-heading mb-4">No products assigned to this category yet.</p>
                        <a href="{{ route('admin.products.create') }}"
                            class="inline-flex items-center gap-2 px-4 h-10 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
                            Add a Product
                        </a>
                    </div>
                @endif
                {{-- @endforelse --}}
            </div>
        </div>
    </div>

    {{-- ================= DELETE CONFIRMATION MODAL ================= --}}
    <div x-data="{ open: false, targetId: null, targetName: '' }"
        @open-delete-modal.window="open = true; targetId = $event.detail.id; targetName = $event.detail.name" x-show="open"
        x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50" @click="open = false"></div>
        <div x-show="open" x-transition class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6">
            <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center mb-4">
                <svg class="w-6 h-6 text-[var(--fe-red)]" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="font-heading font-semibold text-lg mb-1">Delete category?</h3>
            <p class="text-sm text-[var(--fe-ink)]/50 mb-6">
                Are you sure you want to delete <span x-text="targetName" class="font-medium text-[var(--fe-ink)]"></span>?
                This cannot be undone.
            </p>
            <div class="flex items-center gap-3">
                <button @click="open = false" type="button"
                    class="flex-1 px-4 py-2.5 rounded-xl border border-[var(--fe-line)] font-heading text-sm hover:bg-[var(--fe-cloud)] transition">Cancel</button>
                <form :action="'{{ route('admin.categories.destroy', 'CATEGORY_ID') }}'.replace('CATEGORY_ID', targetId)"
                    method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full px-4 py-2.5 rounded-xl bg-[var(--fe-red)] text-white font-heading text-sm hover:bg-red-700 transition">Delete</button>
                </form>
            </div>
        </div>
    </div>
@endsection
