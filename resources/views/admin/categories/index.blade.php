@extends('layouts.admin')

@section('title', 'Categories')
@section('page-title', 'Categories')
@section('page-subtitle', 'Organize your catalog into browsable categories.')

@section('page-actions')
    <a href="{{ route('admin.categories.create') }}"
        class="flex items-center gap-2 px-4 h-11 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        New Category
    </a>
@endsection

@section('content')

    {{-- ================= CLIENT-SIDE SEARCH ================= --}}
    {{-- $categories is a full collection (Category::latest()->get() — not paginated), so search
         filters in the browser via Alpine rather than round-tripping to the server. --}}
    <div x-data="{ search: '' }" class="mb-6">
        <div
            class="flex items-center gap-2 bg-white border border-[var(--fe-line)] rounded-xl px-4 h-11 focus-within:ring-2 focus-within:ring-[var(--fe-emerald)] transition max-w-md">
            <svg class="w-[18px] h-[18px] text-[var(--fe-ink)]/40 shrink-0" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
            </svg>
            <input type="text" x-model="search" placeholder="Search categories…"
                class="bg-transparent outline-none text-sm w-full">
        </div>

        {{-- ================= CATEGORY CARDS ================= --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 mt-6">
            @forelse ($categories as $category)
                <div x-show="search === '' || '{{ strtolower($category->name) }}'.includes(search.toLowerCase())"
                    class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden group flex flex-col">

                    {{-- No image field on Category — use an icon tile as the visual anchor instead --}}
                    <div class="relative h-48 overflow-hidden">

                        @if ($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div
                                class="w-full h-full bg-gradient-to-br from-[var(--fe-emerald-100)] to-[var(--fe-blue-100)] flex items-center justify-center">

                                <svg class="w-12 h-12 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
                                </svg>

                            </div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>

                        @if (method_exists($category, 'products'))
                            <span
                                class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/90 backdrop-blur text-xs font-heading font-medium shadow">
                                {{ $category->products()->count() }} Products
                            </span>
                        @endif

                    </div>

                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="font-heading font-semibold text-base mb-1">{{ $category->name }}</h3>
                        <p class="text-sm text-[var(--fe-ink)]/50 mb-4 line-clamp-2 flex-1">
                            {{ $category->description ?? 'No description added yet.' }}
                        </p>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.categories.show', $category) }}"
                                class="flex-1 text-center px-3 py-2 rounded-lg border border-[var(--fe-line)] text-xs font-heading font-medium hover:bg-[var(--fe-cloud)] transition">View</a>
                            <a href="{{ route('admin.categories.edit', $category) }}"
                                class="flex-1 text-center px-3 py-2 rounded-lg border border-[var(--fe-line)] text-xs font-heading font-medium hover:bg-[var(--fe-cloud)] transition">Edit</a>
                            <button type="button"
                                @click="$dispatch('open-delete-modal', { id: {{ $category->id }}, name: @js($category->name) })"
                                class="p-2 rounded-lg border border-red-200 text-[var(--fe-red)] hover:bg-red-50 transition">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9.5 4h5a1 1 0 011 1v2h-7V5a1 1 0 011-1z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16">
                    <div class="w-14 h-14 rounded-2xl bg-[var(--fe-cloud)] flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-[var(--fe-ink)]/30" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                    </div>
                    <p class="text-[var(--fe-ink)]/50 font-heading mb-4">No categories yet — create your first one.</p>
                    <a href="{{ route('admin.categories.create') }}"
                        class="inline-flex items-center gap-2 px-4 h-10 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
                        New Category
                    </a>
                </div>
            @endforelse
        </div>

        <p class="text-sm text-[var(--fe-ink)]/50 mt-6">{{ $categories->count() }}
            {{ Str::plural('category', $categories->count()) }} total</p>
        {{-- Category::latest()->get() returns the full collection, not a paginator — swap to
             Category::latest()->paginate(12) in the controller and drop in {{ $categories->links() }}
             here if you want server-side pagination instead of the full-collection + Alpine search above. --}}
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
                {{-- 'CATEGORY_ID' is swapped for the real id client-side so one route() call covers every row --}}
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
