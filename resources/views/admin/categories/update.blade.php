@extends('layouts.admin')

@section('title', 'Update Category')
@section('page-title', 'Update Category')
@section('page-subtitle', 'Update the details for ' . $category->name . '.')

@section('content')

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            {{-- Name — required, max 255 --}}
            <div>
                <label for="name" class="block font-heading text-sm font-medium mb-2">
                    Category Name <span class="text-[var(--fe-red)]">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" maxlength="255" required
                       class="w-full h-12 px-4 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm"
                       style="border-color: {{ $errors->has('name') ? 'var(--fe-red)' : 'var(--fe-line)' }};">
                @error('name')
                    <p class="mt-1.5 text-xs text-[var(--fe-red)]">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description — required on update (unlike create, which allows it to be nullable) --}}
            <div>
                <label for="description" class="block font-heading text-sm font-medium mb-2">
                    Description <span class="text-[var(--fe-red)]">*</span>
                </label>
                <textarea id="description" name="description" rows="4" maxlength="255" required
                          x-data="{ count: {{ strlen(old('description', $category->description ?? '')) }} }"
                          x-on:input="count = $event.target.value.length"
                          class="w-full px-4 py-3 rounded-xl border outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm resize-none"
                          style="border-color: {{ $errors->has('description') ? 'var(--fe-red)' : 'var(--fe-line)' }};">{{ old('description', $category->description) }}</textarea>
                <div class="flex items-center justify-between mt-1.5">
                    @error('description')
                        <p class="text-xs text-[var(--fe-red)]">{{ $message }}</p>
                    @else
                        <span></span>
                    @enderror
                    <p class="text-xs text-[var(--fe-ink)]/40" x-text="count + ' / 255'"></p>
                </div>
            </div>

            {{-- Snapshot of current values — handy on an update-specific screen so admins can see
                 what they're about to overwrite before submitting --}}
            <div class="rounded-xl bg-[var(--fe-cloud)] px-4 py-3 flex items-center gap-3 text-xs text-[var(--fe-ink)]/50">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Last updated {{ $category->updated_at?->diffForHumans() ?? 'never' }}
            </div>

            {{-- Form actions --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="flex-1 sm:flex-none px-6 h-12 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
                    Update Category
                </button>
                <a href="{{ route('admin.categories.show', $category) }}"
                   class="flex-1 sm:flex-none text-center px-6 h-12 flex items-center justify-center rounded-xl border border-[var(--fe-line)] font-heading text-sm hover:bg-[var(--fe-cloud)] transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
