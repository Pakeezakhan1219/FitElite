@extends('layouts.admin')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')
@section('page-subtitle', 'Update the details for ' . $category->name . '.')

@section('content')

<div class="max-w-2xl">
    <form
        method="POST"
        action="{{ route('admin.categories.update', $category) }}"
        enctype="multipart/form-data"
        class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6 sm:p-8 space-y-6"
    >
        @csrf
        @method('PUT')

        {{-- Category Name --}}
        <div>
            <label
                for="name"
                class="block font-heading text-sm font-medium mb-2"
            >
                Category Name
                <span class="text-[var(--fe-red)]">*</span>
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $category->name) }}"
                maxlength="255"
                required
                @class([
                    'w-full h-12 px-4 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm',
                    'border-[var(--fe-red)]' => $errors->has('name'),
                    'border-[var(--fe-line)]' => !$errors->has('name'),
                ])
            >

            @error('name')
                <p class="mt-1.5 text-xs text-[var(--fe-red)]">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Description --}}
        <div>
            <label
                for="description"
                class="block font-heading text-sm font-medium mb-2"
            >
                Description
            </label>

            <textarea
                id="description"
                name="description"
                rows="4"
                maxlength="255"
                x-data="{ count: {{ strlen(old('description', $category->description ?? '')) }} }"
                x-on:input="count = $event.target.value.length"
                @class([
                    'w-full px-4 py-3 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm resize-none',
                    'border-[var(--fe-red)]' => $errors->has('description'),
                    'border-[var(--fe-line)]' => !$errors->has('description'),
                ])
            >{{ old('description', $category->description) }}</textarea>

            <div class="flex items-center justify-between mt-1.5">
                @error('description')
                    <p class="text-xs text-[var(--fe-red)]">
                        {{ $message }}
                    </p>
                @else
                    <span></span>
                @enderror

                <p
                    class="text-xs text-[var(--fe-ink)]/40"
                    x-text="count + ' / 255'"
                ></p>
            </div>
        </div>

        {{-- Category Image --}}
        <div
            x-data="{
                preview: '{{ $category->image ? asset('storage/'.$category->image) : '' }}',

                updatePreview(event){
                    const file = event.target.files[0];

                    if(file){
                        this.preview = URL.createObjectURL(file);
                    }
                }
            }"
        >

            <label class="block font-heading text-sm font-medium mb-2">
                Category Image
            </label>

            <div class="border-2 border-dashed border-[var(--fe-line)] rounded-2xl p-5 bg-[var(--fe-cloud)]">

                <template x-if="preview">

                    <img
                        :src="preview"
                        class="w-full h-64 object-cover rounded-xl mb-4"
                    >

                </template>

                <template x-if="!preview">

                    <div class="w-full h-64 rounded-xl bg-white flex items-center justify-center border border-[var(--fe-line)]">

                        <svg
                            class="w-16 h-16 text-gray-300"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                            />
                        </svg>

                    </div>

                </template>

                <input
                    type="file"
                    name="image"
                    accept="image/*"
                    @change="updatePreview"
                    class="mt-5 block w-full text-sm
                           file:px-4
                           file:py-2
                           file:rounded-lg
                           file:border-0
                           file:bg-[var(--fe-emerald)]
                           file:text-white
                           hover:file:bg-[var(--fe-emerald-dk)]"
                >

                <p class="text-xs text-gray-500 mt-2">
                    Leave empty if you don't want to change the current image.
                </p>

                @error('image')
                    <p class="text-xs text-red-600 mt-2">
                        {{ $message }}
                    </p>
                @enderror

            </div>

        </div>

        {{-- Last Updated --}}
        <div class="rounded-xl bg-[var(--fe-cloud)] px-4 py-3 flex items-center gap-3 text-xs text-[var(--fe-ink)]/50">

            <svg
                class="w-4 h-4 shrink-0"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                />
            </svg>

            Last updated {{ $category->updated_at?->diffForHumans() ?? 'never' }}

        </div>

        {{-- Buttons --}}
        <div class="flex items-center gap-3 pt-2">

            <button
                type="submit"
                class="flex-1 sm:flex-none px-6 h-12 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition"
            >
                Save Changes
            </button>

            <a
                href="{{ route('admin.categories.show', $category) }}"
                class="flex-1 sm:flex-none text-center px-6 h-12 flex items-center justify-center rounded-xl border border-[var(--fe-line)] font-heading text-sm hover:bg-[var(--fe-cloud)] transition"
            >
                Cancel
            </a>

        </div>

    </form>
</div>

@endsection