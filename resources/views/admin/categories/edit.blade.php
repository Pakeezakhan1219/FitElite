@extends('layouts.admin')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')
@section('page-subtitle', 'Update the details for ' . $category->name . '.')

@section('content')

    <div class="max-w-2xl">
        <form
            method="POST"
            action="{{ route('admin.categories.update', $category) }}"
            class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6 sm:p-8 space-y-6"
        >
            @csrf
            @method('PUT')

            {{-- Name --}}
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
                    <span class="text-[var(--fe-red)]">*</span>
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    maxlength="255"
                    required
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

            {{-- Form Actions --}}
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