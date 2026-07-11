@extends('layouts.admin')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')
@section('page-subtitle', 'Update the details for ' . $product->name . '.')

@section('content')

    <form
        method="POST"
        action="{{ route('admin.products.update', $product) }}"
        enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-3 gap-6"
    >
        @csrf
        @method('PUT')

        {{-- ================= LEFT: MAIN DETAILS ================= --}}
        <div class="lg:col-span-2 space-y-6">

            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6 sm:p-8 space-y-6">

                {{-- Name --}}
                <div>
                    <label for="name" class="block font-heading text-sm font-medium mb-2">
                        Product Name <span class="text-[var(--fe-red)]">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $product->name) }}"
                        maxlength="255"
                        required
                        @class([
                            'w-full h-12 px-4 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm',
                            'border-[var(--fe-red)]' => $errors->has('name'),
                            'border-[var(--fe-line)]' => !$errors->has('name'),
                        ])
                    >

                    @error('name')
                        <p class="mt-1.5 text-xs text-[var(--fe-red)]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category --}}
                <div>
                    <label for="category_id" class="block font-heading text-sm font-medium mb-2">
                        Category <span class="text-[var(--fe-red)]">*</span>
                    </label>

                    <select
                        id="category_id"
                        name="category_id"
                        required
                        @class([
                            'w-full h-12 px-4 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm bg-white',
                            'border-[var(--fe-red)]' => $errors->has('category_id'),
                            'border-[var(--fe-line)]' => !$errors->has('category_id'),
                        ])
                    >
                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <p class="mt-1.5 text-xs text-[var(--fe-red)]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="block font-heading text-sm font-medium mb-2">
                        Description <span class="text-[var(--fe-red)]">*</span>
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        required
                        @class([
                            'w-full px-4 py-3 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm resize-none',
                            'border-[var(--fe-red)]' => $errors->has('description'),
                            'border-[var(--fe-line)]' => !$errors->has('description'),
                        ])
                    >{{ old('description', $product->description) }}</textarea>

                    @error('description')
                        <p class="mt-1.5 text-xs text-[var(--fe-red)]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Price + Stock --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    {{-- Price --}}
                    <div>
                        <label for="price" class="block font-heading text-sm font-medium mb-2">
                            Price (Rs.) <span class="text-[var(--fe-red)]">*</span>
                        </label>

                        <input
                            type="number"
                            id="price"
                            name="price"
                            value="{{ old('price', $product->price) }}"
                            step="0.01"
                            min="0"
                            required
                            @class([
                                'w-full h-12 px-4 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm',
                                'border-[var(--fe-red)]' => $errors->has('price'),
                                'border-[var(--fe-line)]' => !$errors->has('price'),
                            ])
                        >

                        @error('price')
                            <p class="mt-1.5 text-xs text-[var(--fe-red)]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Stock --}}
                    <div>
                        <label for="stock" class="block font-heading text-sm font-medium mb-2">
                            Stock Quantity <span class="text-[var(--fe-red)]">*</span>
                        </label>

                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            value="{{ old('stock', $product->stock) }}"
                            min="0"
                            required
                            @class([
                                'w-full h-12 px-4 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm',
                                'border-[var(--fe-red)]' => $errors->has('stock'),
                                'border-[var(--fe-line)]' => !$errors->has('stock'),
                            ])
                        >

                        @error('stock')
                            <p class="mt-1.5 text-xs text-[var(--fe-red)]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= RIGHT: IMAGE UPLOAD ================= --}}
        <div class="lg:col-span-1 space-y-6">

            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6">

                <label class="block font-heading text-sm font-medium mb-2">
                    Product Image
                </label>

                <p class="text-xs text-[var(--fe-ink)]/40 mb-4">
                    Leave empty to keep the current image. JPG, JPEG, PNG or SVG. Max 2MB.
                </p>

                <div
                    x-data="{
                        preview: {{ $product->image ? "'" . asset('storage/' . $product->image) . "'" : 'null' }},
                        fileName: ''
                    }"
                >
                    <label
                        for="image"
                        @class([
                            'relative flex flex-col items-center justify-center h-56 rounded-xl border-2 border-dashed cursor-pointer hover:border-[var(--fe-emerald)] transition overflow-hidden bg-[var(--fe-cloud)]',
                            'border-[var(--fe-red)]' => $errors->has('image'),
                            'border-[var(--fe-line)]' => !$errors->has('image'),
                        ])
                    >
                        <template x-if="!preview">
                            <div class="flex flex-col items-center gap-2 text-[var(--fe-ink)]/40 px-4 text-center">
                                <svg
                                    class="w-8 h-8"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M4 8h.01M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z"
                                    />
                                </svg>

                                <span class="text-xs font-heading">
                                    Click to upload an image
                                </span>
                            </div>
                        </template>

                        <img
                            :src="preview"
                            x-show="preview"
                            x-cloak
                            class="w-full h-full object-cover"
                            alt="Product preview"
                        >

                        <input
                            id="image"
                            name="image"
                            type="file"
                            accept=".jpg,.jpeg,.png,.svg"
                            class="absolute inset-0 opacity-0 cursor-pointer"
                            @change="
                                const f = $event.target.files[0];
                                if (f) {
                                    preview = URL.createObjectURL(f);
                                    fileName = f.name;
                                }
                            "
                        >
                    </label>

                    <p
                        class="mt-2 text-xs text-[var(--fe-ink)]/50 truncate"
                        x-show="fileName"
                        x-text="fileName"
                    ></p>
                </div>

                @error('image')
                    <p class="mt-2 text-xs text-[var(--fe-red)]">{{ $message }}</p>
                @enderror
            </div>

            {{-- Form Actions --}}
            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6 flex flex-col gap-3">
                <button
                    type="submit"
                    class="px-6 h-12 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition"
                >
                    Save Changes
                </button>

                <a
                    href="{{ route('admin.products.show', $product) }}"
                    class="text-center px-6 h-12 flex items-center justify-center rounded-xl border border-[var(--fe-line)] font-heading text-sm hover:bg-[var(--fe-cloud)] transition"
                >
                    Cancel
                </a>
            </div>
        </div>
    </form>

@endsection