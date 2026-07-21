@extends('layouts.admin')

@section('title', 'Update Product')
@section('page-title', 'Update Product')
@section('page-subtitle', 'Update the details for ' . $product->name . '.')

@section('content')

    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @method('PUT')

        {{-- ================= LEFT: MAIN DETAILS ================= --}}
        <div class="lg:col-span-2 space-y-6">

            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6 sm:p-8 space-y-6">

                {{-- Name — required, max 255 --}}
                <div>
                    <label for="name" class="block font-heading text-sm font-medium mb-2">
                        Product Name <span class="text-[var(--fe-red)]">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
                        maxlength="255" required
                        class="w-full h-12 px-4 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm"
                        style="border-color: {{ $errors->has('name') ? 'var(--fe-red)' : 'var(--fe-line)' }};">
                    @error('name')
                        <p class="mt-1.5 text-xs text-[var(--fe-red)]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category — required, must exist in categories table --}}
                <div>
                    <label for="category_id" class="block font-heading text-sm font-medium mb-2">
                        Category <span class="text-[var(--fe-red)]">*</span>
                    </label>
                    <select id="category_id" name="category_id" required
                        class="w-full h-12 px-4 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm bg-white"
                        style="border-color: {{ $errors->has('category_id') ? 'var(--fe-red)' : 'var(--fe-line)' }};">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1.5 text-xs text-[var(--fe-red)]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description — required --}}
                <div>
                    <label for="description" class="block font-heading text-sm font-medium mb-2">
                        Description <span class="text-[var(--fe-red)]">*</span>
                    </label>
                    <textarea id="description" name="description" rows="5" required
                        class="w-full px-4 py-3 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm resize-none"
                        style="border-color: {{ $errors->has('description') ? 'var(--fe-red)' : 'var(--fe-line)' }};">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs text-[var(--fe-red)]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Price + Stock --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="price" class="block font-heading text-sm font-medium mb-2">
                            Price (Rs.) <span class="text-[var(--fe-red)]">*</span>
                        </label>
                        <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}"
                            step="0.01" min="0" required
                            class="w-full h-12 px-4 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm"
                            style="border-color: {{ $errors->has('price') ? 'var(--fe-red)' : 'var(--fe-line)' }};">
                        @error('price')
                            <p class="mt-1.5 text-xs text-[var(--fe-red)]">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="stock" class="block font-heading text-sm font-medium mb-2">
                            Stock Quantity <span class="text-[var(--fe-red)]">*</span>
                        </label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}"
                            min="0" required
                            class="w-full h-12 px-4 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm"
                            style="border-color: {{ $errors->has('stock') ? 'var(--fe-red)' : 'var(--fe-line)' }};">
                        @error('stock')
                            <p class="mt-1.5 text-xs text-[var(--fe-red)]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Snapshot of current values — handy on a dedicated update screen --}}
            <div class="rounded-xl bg-[var(--fe-cloud)] px-4 py-3 flex items-center gap-3 text-xs text-[var(--fe-ink)]/50">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Last updated {{ $product->updated_at?->diffForHumans() ?? 'never' }}
            </div>
        </div>

        {{-- ================= RIGHT: IMAGE UPLOAD ================= --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6">
                <label class="block font-heading text-sm font-medium mb-2">Product Image</label>
                <p class="text-xs text-[var(--fe-ink)]/40 mb-4">Leave empty to keep the current image. JPG, JPEG, PNG or
                    SVG. Max 2MB.</p>

                {{-- Image picker with live preview, defaulting to the product's current image --}}
                <div x-data="{ preview: {{ $product->image ? "'" . asset('storage/' . $product->image) . "'" : 'null' }}, fileName: '' }">
                    <label for="image"
                        class="relative flex flex-col items-center justify-center h-56 rounded-xl border-2 border-dashed cursor-pointer hover:border-[var(--fe-emerald)] transition overflow-hidden bg-[var(--fe-cloud)]"
                        style="border-color: {{ $errors->has('image') ? 'var(--fe-red)' : 'var(--fe-line)' }};">
                        <template x-if="!preview">
                            <div class="flex flex-col items-center gap-2 text-[var(--fe-ink)]/40 px-4 text-center">
                                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M4 8h.01M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                </svg>
                                <span class="text-xs font-heading">Click to upload an image</span>
                            </div>
                        </template>
                        <img :src="preview" x-show="preview" x-cloak class="w-full h-full object-cover">
                        <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.svg"
                            class="absolute inset-0 opacity-0 cursor-pointer"
                            @change="const f = $event.target.files[0]; if (f) { preview = URL.createObjectURL(f); fileName = f.name; }">
                    </label>
                    <p class="mt-2 text-xs text-[var(--fe-ink)]/50 truncate" x-show="fileName" x-text="fileName"></p>
                </div>
                @error('image')
                    <p class="mt-2 text-xs text-[var(--fe-red)]">{{ $message }}</p>
                @enderror
            </div>

            {{-- Form actions --}}
            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6 flex flex-col gap-3">
                <button type="submit"
                    class="px-6 h-12 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
                    Update Product
                </button>
                <a href="{{ route('products.show', $product) }}"
                    class="text-center px-6 h-12 flex items-center justify-center rounded-xl border border-[var(--fe-line)] font-heading text-sm hover:bg-[var(--fe-cloud)] transition">
                    Cancel
                </a>
            </div>
        </div>
    </form>
@endsection
