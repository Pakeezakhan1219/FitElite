@extends('layouts.admin')

@section('title', 'Products')
@section('page-title', 'Products')
@section('page-subtitle', 'Manage your product catalog.')

@section('page-actions')
    <a href="{{ route('admin.products.create') }}"
        class="flex items-center gap-2 px-4 h-11 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        New Product
    </a>
@endsection

@section('content')

    {{-- $products comes from Product::with('category')->latest()->get() — a full collection,
         so search/filter run client-side via Alpine rather than a server round-trip. --}}
    <div x-data="{ search: '' }">

        {{-- ================= TOOLBAR ================= --}}
        <div
            class="flex items-center gap-2 bg-white border border-[var(--fe-line)] rounded-xl px-4 h-11 focus-within:ring-2 focus-within:ring-[var(--fe-emerald)] transition max-w-md mb-6">
            <svg class="w-[18px] h-[18px] text-[var(--fe-ink)]/40 shrink-0" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
            </svg>
            <input type="text" x-model="search" placeholder="Search products…"
                class="bg-transparent outline-none text-sm w-full">
        </div>

        {{-- ================= PRODUCTS TABLE ================= --}}
        <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr
                            class="text-left text-[var(--fe-ink)]/40 font-heading text-xs uppercase tracking-wide border-b border-[var(--fe-line)]">
                            <th class="px-6 py-3 font-medium">Product</th>
                            <th class="px-6 py-3 font-medium">Category</th>
                            <th class="px-6 py-3 font-medium">Price</th>
                            <th class="px-6 py-3 font-medium">Stock</th>
                            <th class="px-6 py-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--fe-line)]">
                        @forelse ($products as $product)
                            <tr x-show="search === '' || '{{ strtolower($product->name) }}'.includes(search.toLowerCase())"
                                class="hover:bg-[var(--fe-cloud)] transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/products/placeholder.jpg') }}"
                                            class="w-11 h-11 rounded-lg object-cover bg-[var(--fe-cloud)] shrink-0"
                                            alt="{{ $product->name }}">
                                        <div class="min-w-0">
                                            <p class="font-heading font-medium truncate">{{ $product->name }}</p>
                                            <p class="text-xs text-[var(--fe-ink)]/40 truncate">
                                                {{ Str::limit($product->description, 40) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex px-2.5 py-1 rounded-full text-xs font-heading font-medium bg-[var(--fe-blue-100)] text-[var(--fe-blue)]">
                                        {{ $product->category->name ?? 'Uncategorized' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-heading font-semibold">Rs. {{ number_format($product->price, 2) }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($product->stock > 10)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-heading font-medium bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-emerald)]"></span>
                                            {{ $product->stock }} in stock
                                        </span>
                                    @elseif($product->stock > 0)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-heading font-medium bg-amber-50 text-[var(--fe-amber)]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-amber)]"></span>
                                            {{ $product->stock }} left
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-heading font-medium bg-red-50 text-[var(--fe-red)]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-red)]"></span> Out of stock
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.products.show', $product) }}"
                                            class="p-2 rounded-lg border border-[var(--fe-line)] hover:bg-[var(--fe-cloud)] transition"
                                            title="View">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                            class="p-2 rounded-lg border border-[var(--fe-line)] hover:bg-[var(--fe-cloud)] transition"
                                            title="Edit">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <button type="button"
                                            @click="$dispatch('open-delete-modal', { id: {{ $product->id }}, name: @js($product->name) })"
                                            class="p-2 rounded-lg border border-red-200 text-[var(--fe-red)] hover:bg-red-50 transition"
                                            title="Delete">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9.5 4h5a1 1 0 011 1v2h-7V5a1 1 0 011-1z" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <p class="text-[var(--fe-ink)]/50 font-heading mb-4">No products yet — add your first
                                        one.</p>
                                    <a href="{{ route('admmin.products.create') }}"
                                        class="inline-flex items-center gap-2 px-4 h-10 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
                                        New Product
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <p class="text-sm text-[var(--fe-ink)]/50 mt-4">{{ $products->count() }}
            {{ Str::plural('product', $products->count()) }} total</p>
        {{-- Product::with('category')->latest()->get() isn't paginated — switch to ->paginate(15)
             in the controller and use {{ $products->links() }} here for server-side pagination. --}}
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
            <h3 class="font-heading font-semibold text-lg mb-1">Delete product?</h3>
            <p class="text-sm text-[var(--fe-ink)]/50 mb-6">
                Are you sure you want to delete <span x-text="targetName"
                    class="font-medium text-[var(--fe-ink)]"></span>? This cannot be undone.
            </p>
            <div class="flex items-center gap-3">
                <button @click="open = false" type="button"
                    class="flex-1 px-4 py-2.5 rounded-xl border border-[var(--fe-line)] font-heading text-sm hover:bg-[var(--fe-cloud)] transition">Cancel</button>
                <form :action="'{{ route('admin.products.destroy', 'PRODUCT_ID') }}'.replace('PRODUCT_ID', targetId)"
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
