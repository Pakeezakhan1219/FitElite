@extends('layouts.admin')

@section('title', 'New Category')
@section('page-title', 'New Category')
@section('page-subtitle', 'Add a new category to organize your product catalog.')

@section('content')

    <div class="max-w-2xl">
        <form
            method="POST"
            action="{{ route('admin.categories.store') }}"
            enctype="multipart/form-data"
            class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6 sm:p-8 space-y-6"
        >
            @csrf

            {{-- Name — required, max 255 --}}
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
                    value="{{ old('name') }}"
                    maxlength="255"
                    required
                    placeholder="e.g. Strength Training"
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

            {{-- Description — nullable, max 255 --}}
            <div>
                <label
                    for="description"
                    class="block font-heading text-sm font-medium mb-2"
                >
                    Description
                    <span class="text-[var(--fe-ink)]/40 font-normal">
                        (optional)
                    </span>
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    maxlength="255"
                    x-data="{ count: {{ strlen(old('description', '')) }} }"
                    x-on:input="count = $event.target.value.length"
                    placeholder="A short, clear description of what belongs in this category…"
                    @class([
                        'w-full px-4 py-3 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm resize-none',
                        'border-[var(--fe-red)]' => $errors->has('description'),
                        'border-[var(--fe-line)]' => !$errors->has('description'),
                    ])
                >{{ old('description') }}</textarea>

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
        preview: null,
        updatePreview(event) {
            const file = event.target.files[0];

            if (!file) {
                this.preview = null;
                return;
            }

            this.preview = URL.createObjectURL(file);
        }
    }"
>
    <label
        for="image"
        class="block font-heading text-sm font-medium mb-2"
    >
        Category Image
        <span class="text-[var(--fe-ink)]/40 font-normal">
            (optional)
        </span>
    </label>

    <div
        class="border-2 border-dashed border-[var(--fe-line)] rounded-2xl p-6 transition hover:border-[var(--fe-emerald)] bg-[var(--fe-cloud)]"
    >

        <div class="flex flex-col items-center text-center">

            <template x-if="!preview">
                <div class="space-y-3">

                    <div class="mx-auto w-20 h-20 rounded-full bg-white border border-[var(--fe-line)] flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-10 h-10 text-gray-400"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M3 16l5-5a2 2 0 012.828 0L16 16m-2-2l1-1a2 2 0 012.828 0L21 16m-9-9h.01M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>

                    <div>
                        <p class="font-medium">
                            Click to upload an image
                        </p>

                        <p class="text-sm text-gray-500">
                            JPG, PNG or WEBP (Max 2MB)
                        </p>
                    </div>
                </div>
            </template>

            <template x-if="preview">
                <img
                    :src="preview"
                    class="w-48 h-48 object-cover rounded-2xl shadow border border-[var(--fe-line)]"
                >
            </template>

            <input
                id="image"
                type="file"
                name="image"
                accept="image/*"
                @change="updatePreview"
                class="mt-5 block w-full text-sm
                       file:mr-4
                       file:px-4
                       file:py-2
                       file:rounded-lg
                       file:border-0
                       file:bg-[var(--fe-emerald)]
                       file:text-white
                       file:font-medium
                       hover:file:bg-[var(--fe-emerald-dk)]"
            >
        </div>
    </div>

    @error('image')
        <p class="mt-2 text-xs text-[var(--fe-red)]">
            {{ $message }}
        </p>
    @enderror
</div>

            {{-- Form actions --}}
            <div class="flex items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="flex-1 sm:flex-none px-6 h-12 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition"
                >
                    Save Category
                </button>

                <a
                    href="{{ route('admin.categories.index') }}"
                    class="flex-1 sm:flex-none text-center px-6 h-12 flex items-center justify-center rounded-xl border border-[var(--fe-line)] font-heading text-sm hover:bg-[var(--fe-cloud)] transition"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>

@endsection