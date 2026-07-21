@extends('layouts.admin')

@section('title', $product->name)
@section('page-title', $product->name)
@section('page-subtitle', 'Product details.')

@section('page-actions')
    <a href="{{ route('admin.products.edit', $product) }}"
        class="flex items-center gap-2 px-4 h-11 rounded-xl border border-[var(--fe-line)] font-heading text-sm hover:bg-[var(--fe-cloud)] transition">
        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
        </svg>
        Edit
    </a>
    <a href="{{ route('admin.products.index') }}"
        class="flex items-center gap-2 px-4 h-11 rounded-xl bg-[var(--fe-ink)] text-white font-heading text-sm hover:bg-[var(--fe-charcoal)] transition">
        Back to Products
    </a>
@endsection

@section('content')

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- ================= IMAGE ================= --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden aspect-square">
                <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/products/placeholder.jpg') }}"
                    alt="{{ $product->name }}" class="w-full h-full object-cover">
            </div>
        </div>

        {{-- ================= DETAILS ================= --}}
        <div class="lg:col-span-3 space-y-6">

            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4 mb-4">
                    <div>
                        <span
                            class="inline-flex px-2.5 py-1 rounded-full text-xs font-heading font-medium bg-[var(--fe-blue-100)] text-[var(--fe-blue)] mb-3">
                            {{ $product->category->name ?? 'Uncategorized' }}
                        </span>
                        <h2 class="font-heading font-semibold text-2xl">{{ $product->name }}</h2>
                    </div>
                    @if ($product->stock > 10)
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-heading font-medium bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)] shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-emerald)]"></span> In Stock
                        </span>
                    @elseif($product->stock > 0)
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-heading font-medium bg-amber-50 text-[var(--fe-amber)] shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-amber)]"></span> Low Stock
                        </span>
                    @else
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-heading font-medium bg-red-50 text-[var(--fe-red)] shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-red)]"></span> Out of Stock
                        </span>
                    @endif
                </div>

                <p class="font-display text-4xl mb-6">Rs. {{ number_format($product->price, 2) }}</p>

                <p class="font-heading text-[11px] uppercase tracking-widest text-[var(--fe-ink)]/40 mb-1">Description</p>
                <p class="text-sm text-[var(--fe-ink)]/70 leading-relaxed">{{ $product->description }}</p>
            </div>

            {{-- ================= SPECIFICATIONS ================= --}}
            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-[var(--fe-line)]">
                    <h3 class="font-heading font-semibold">Specifications</h3>
                </div>
                <dl class="divide-y divide-[var(--fe-line)]">
                    <div class="flex items-center justify-between px-6 py-3.5 text-sm">
                        <dt class="text-[var(--fe-ink)]/50">Category</dt>
                        <dd class="font-medium">{{ $product->category->name ?? 'Uncategorized' }}</dd>
                    </div>
                    <div class="flex items-center justify-between px-6 py-3.5 text-sm">
                        <dt class="text-[var(--fe-ink)]/50">Price</dt>
                        <dd class="font-medium">Rs. {{ number_format($product->price, 2) }}</dd>
                    </div>
                    <div class="flex items-center justify-between px-6 py-3.5 text-sm">
                        <dt class="text-[var(--fe-ink)]/50">Stock Quantity</dt>
                        <dd class="font-medium">{{ $product->stock }} units</dd>
                    </div>
                    <div class="flex items-center justify-between px-6 py-3.5 text-sm">
                        <dt class="text-[var(--fe-ink)]/50">Added On</dt>
                        <dd class="font-medium">{{ $product->created_at?->format('M d, Y') ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between px-6 py-3.5 text-sm">
                        <dt class="text-[var(--fe-ink)]/50">Last Updated</dt>
                        <dd class="font-medium">{{ $product->updated_at?->format('M d, Y') ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            {{-- ================= DANGER ZONE ================= --}}
            <div class="bg-white rounded-2xl border border-red-200 shadow-sm p-6 flex items-center justify-between gap-4"
                x-data="{ open: false }">
                <div>
                    <p class="font-heading font-semibold text-sm">Delete this product</p>
                    <p class="text-xs text-[var(--fe-ink)]/50 mt-0.5">This action cannot be undone.</p>
                </div>
                <button type="button" @click="open = true"
                    class="px-4 h-10 rounded-xl border border-red-200 text-[var(--fe-red)] font-heading text-sm hover:bg-red-50 transition shrink-0">
                    Delete
                </button>

                <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                    <div class="absolute inset-0 bg-black/50" @click="open = false"></div>
                    <div x-show="open" x-transition class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6">
                        <h3 class="font-heading font-semibold text-lg mb-1">Delete product?</h3>
                        <p class="text-sm text-[var(--fe-ink)]/50 mb-6">
                            Are you sure you want to delete <span
                                class="font-medium text-[var(--fe-ink)]">{{ $product->name }}</span>? This cannot be
                            undone.
                        </p>
                        <div class="flex items-center gap-3">
                            <button @click="open = false" type="button"
                                class="flex-1 px-4 py-2.5 rounded-xl border border-[var(--fe-line)] font-heading text-sm hover:bg-[var(--fe-cloud)] transition">Cancel</button>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full px-4 py-2.5 rounded-xl bg-[var(--fe-red)] text-white font-heading text-sm hover:bg-red-700 transition">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
