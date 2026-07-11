@extends('layouts.admin')

@section('title', 'New Category')
@section('page-title', 'New Category')
@section('page-subtitle', 'Add a new category to organize your product catalog.')

@section('content')

    <div class="max-w-2xl">
        <form
            method="POST"
            action="{{ route('admin.categories.store') }}"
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