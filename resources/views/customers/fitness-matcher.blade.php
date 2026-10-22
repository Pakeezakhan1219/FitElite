
@extends('layouts.customers')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-[#F0FAF4] via-white to-[#F8FCF9]">
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Header --}}
        <section class="relative mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-[#087F4F] via-[#0FA968] to-[#26C281] p-6 text-white shadow-lg shadow-green-900/10 sm:p-8">
            <div class="absolute -right-10 -top-14 h-48 w-48 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-16 right-32 h-40 w-40 rounded-full bg-white/10"></div>

            <div class="relative flex items-center gap-4">
                <div class="hidden h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/15 sm:flex">
                    <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 8v8m-3-6v4m17-6v8m-3-6v4M3.5 12h17M8 9h8v6H8z"/>
                    </svg>
                </div>
                <div>
                    <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-semibold tracking-wide">
                        YOUR PERSONAL FITNESS GUIDE
                    </span>
                    <h1 class="mt-3 text-2xl font-extrabold sm:text-3xl">
                        Find Your Perfect Match
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-white/85">
                        Tell us your goals and discover fitness products tailored to your
                        routine, experience and budget.
                    </p>
                </div>
            </div>
        </section>

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="mb-2 font-semibold">Please check your answers:</p>
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Quiz --}}
        <section class="mb-10">
            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-lg font-bold text-[#0A965D]">
                    01
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Your Fitness Profile</h2>
                    <p class="mt-1 text-sm text-gray-500">A few quick details help us personalize your matches.</p>
                </div>
            </div>

            <div class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm shadow-green-900/5 sm:p-7">
                <form action="{{ route('fitness-matcher.recommend') }}" method="POST" class="space-y-6">
                    @csrf

                    {{-- Fitness goal --}}
                    <div>
                        <label for="goal" class="mb-2 block text-sm font-semibold text-gray-800">
                            What is your main fitness goal?
                        </label>

                        @php
                            $goals = [
                                'fat_loss' => ['label' => 'Fat Loss', 'description' => 'Stay active and work toward your goals', 'icon' => '↗', 'color' => 'orange'],
                                'muscle_gain' => ['label' => 'Muscle Gain', 'description' => 'Support strength and muscle training', 'icon' => '✦', 'color' => 'green'],
                                'endurance' => ['label' => 'Endurance', 'description' => 'Build stamina for your workouts', 'icon' => '⚡', 'color' => 'blue'],
                                'flexibility' => ['label' => 'Flexibility', 'description' => 'Improve mobility and movement', 'icon' => '〰', 'color' => 'purple'],
                            ];
                        @endphp

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            @foreach ($goals as $value => $goal)
                                @php
                                    $goalColors = [
                                        'orange' => ['bg' => 'bg-orange-50', 'icon' => 'text-orange-600', 'border' => 'peer-checked:border-orange-400', 'selected' => 'peer-checked:bg-orange-50/70'],
                                        'green' => ['bg' => 'bg-green-50', 'icon' => 'text-green-700', 'border' => 'peer-checked:border-[#0FA968]', 'selected' => 'peer-checked:bg-green-50/70'],
                                        'blue' => ['bg' => 'bg-blue-50', 'icon' => 'text-blue-600', 'border' => 'peer-checked:border-blue-400', 'selected' => 'peer-checked:bg-blue-50/70'],
                                        'purple' => ['bg' => 'bg-purple-50', 'icon' => 'text-purple-600', 'border' => 'peer-checked:border-purple-400', 'selected' => 'peer-checked:bg-purple-50/70'],
                                    ];
                                    $palette = $goalColors[$goal['color']];
                                @endphp

                                <label class="group cursor-pointer">
                                    <input type="radio" name="goal" value="{{ $value }}" required
                                           class="peer sr-only"
                                           {{ old('goal', $quiz['goal'] ?? '') === $value ? 'checked' : '' }}>

                                    <div class="flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 transition duration-200 hover:-translate-y-0.5 hover:border-green-300 hover:shadow-sm {{ $palette['border'] }} {{ $palette['selected'] }} peer-focus-visible:ring-2 peer-focus-visible:ring-[#0FA968]">
                                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $palette['bg'] }} text-2xl {{ $palette['icon'] }}">
                                            {{ $goal['icon'] }}
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-sm font-bold text-gray-900">{{ $goal['label'] }}</span>
                                            <span class="mt-1 block text-xs leading-5 text-gray-500">{{ $goal['description'] }}</span>
                                        </span>
                                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-gray-300 text-xs text-transparent peer-checked:border-[#0FA968] peer-checked:bg-[#0FA968] peer-checked:text-white">✓</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Experience --}}
                    <div>
                        <label for="level" class="mb-2 block text-sm font-semibold text-gray-800">
                            Experience Level
                        </label>
                        <select id="level" name="level" required
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3.5 text-sm text-gray-800 outline-none transition focus:border-[#0FA968] focus:bg-white focus:ring-2 focus:ring-[#0FA968]/15">
                            <option value="">Choose your experience level</option>
                            <option value="beginner" {{ old('level', $quiz['level'] ?? '') === 'beginner' ? 'selected' : '' }}>Beginner</option>
                            <option value="intermediate" {{ old('level', $quiz['level'] ?? '') === 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                            <option value="advanced" {{ old('level', $quiz['level'] ?? '') === 'advanced' ? 'selected' : '' }}>Advanced</option>
                        </select>
                    </div>

                    {{-- Days per week --}}
                    <div>
                        <label for="days_per_week" class="mb-2 block text-sm font-semibold text-gray-800">
                            How many days can you train each week?
                        </label>
                        <select id="days_per_week" name="days_per_week" required
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3.5 text-sm text-gray-800 outline-none transition focus:border-[#0FA968] focus:bg-white focus:ring-2 focus:ring-[#0FA968]/15">
                            @for ($day = 1; $day <= 7; $day++)
                                <option value="{{ $day }}" {{ (string) old('days_per_week', $quiz['days_per_week'] ?? 3) === (string) $day ? 'selected' : '' }}>
                                    {{ $day }} {{ $day === 1 ? 'day' : 'days' }} per week
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{-- Budget --}}
                    <div>
                        <label for="budget" class="mb-2 block text-sm font-semibold text-gray-800">
                            Your Budget <span class="font-normal text-gray-500">(Optional)</span>
                        </label>
                        <div class="flex overflow-hidden rounded-xl border border-gray-200 bg-gray-50 transition focus-within:border-[#0FA968] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#0FA968]/15">
                            <span class="flex items-center border-r border-gray-200 bg-green-50 px-4 text-sm font-bold text-[#0A965D]">PKR</span>
                            <input id="budget" type="number" name="budget" min="0" step="any"
                                   value="{{ old('budget', $quiz['budget'] ?? '') }}"
                                   placeholder="Enter your spending limit"
                                   class="w-full min-w-0 bg-transparent px-4 py-3.5 text-sm text-gray-800 outline-none placeholder:text-gray-400">
                        </div>
                        <p class="mt-2 text-xs text-gray-500">Leave blank if you don't have a specific budget.</p>
                    </div>

                    <div class="border-t border-gray-100 pt-5">
                        <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#0FA968] to-[#0B945B] px-6 py-3.5 text-sm font-bold text-white shadow-md shadow-green-700/15 transition hover:-translate-y-0.5 hover:from-[#0B945B] hover:to-[#087D4D] sm:w-auto">
                            Find My Recommendations
                            <span aria-hidden="true">→</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        {{-- Results --}}
        @if (isset($result) && is_array($result) && !empty($result['success']) && !empty($result['recommendations']))
            <section id="recommendations" class="scroll-mt-6">
                <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-lg font-bold text-[#0A965D]">
                            02
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Your Recommended Products</h2>
                            <p class="mt-1 text-sm text-gray-500">Personalized picks for your fitness journey.</p>
                        </div>
                    </div>

                    <a href="{{ route('fitness-matcher.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-green-200 bg-green-50 px-4 py-2 text-sm font-semibold text-[#087F4F] transition hover:bg-green-100">
                        Retake Quiz
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($result['recommendations'] as $product)
                        <article class="group flex gap-4 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-green-300 hover:shadow-md">

                            {{-- Product image --}}
                            <div class="relative flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-green-50 to-emerald-100/70 p-2">
                                @if (!empty($product['image']))
                                    <img
                                        src="{{ \Illuminate\Support\Str::startsWith($product['image'], ['http://', 'https://']) ? $product['image'] : asset('storage/' . ltrim($product['image'], '/')) }}"
                                        alt="{{ $product['name'] ?? 'Recommended product' }}"
                                        loading="lazy"
                                        class="h-full w-full object-contain transition duration-300 group-hover:scale-105"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                    <div class="hidden h-full w-full items-center justify-center text-[#0FA968]">
                                        <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 8v8m-3-6v4m17-6v8m-3-6v4M3.5 12h17"/>
                                        </svg>
                                    </div>
                                @else
                                    <svg class="h-9 w-9 text-[#0FA968]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 8v8m-3-6v4m17-6v8m-3-6v4M3.5 12h17"/>
                                    </svg>
                                @endif
                            </div>

                            {{-- Product details --}}
                            <div class="flex min-w-0 flex-1 flex-col">
                                @if (!empty($product['category']))
                                    <span class="mb-1 w-fit rounded-full bg-green-50 px-2 py-1 text-[10px] font-semibold text-green-700">
                                        {{ $product['category'] }}
                                    </span>
                                @endif

                                <h3 class="line-clamp-2 text-sm font-bold leading-5 text-gray-900">
                                    {{ $product['name'] ?? 'Recommended Product' }}
                                </h3>

                                @php
                                    $rawScore = $product['match_score'] ?? $product['score'] ?? null;
                                    $matchScore = is_numeric($rawScore) ? (float) $rawScore : null;
                                    if ($matchScore !== null && $matchScore > 0 && $matchScore <= 1) {
                                        $matchScore *= 100;
                                    }
                                @endphp

                                @if ($matchScore !== null)
                                    <div class="mt-2 flex items-center gap-2">
                                        <span class="rounded-md bg-green-100 px-2 py-1 text-[11px] font-bold text-green-800">
                                            {{ number_format(max(0, min(100, $matchScore)), 0) }}% match
                                        </span>
                                    </div>
                                @endif

                                @if (isset($product['price']) && is_numeric($product['price']))
                                    <p class="mt-2 text-sm font-extrabold text-gray-900">
                                        <span class="text-xs font-semibold text-[#0FA968]">PKR</span>
                                        {{ number_format((float) $product['price']) }}
                                    </p>
                                @endif

                                @if (isset($product['stock']) && is_numeric($product['stock']))
                                    <p class="mt-1 text-xs {{ (int) $product['stock'] > 0 ? 'text-green-700' : 'text-red-600' }}">
                                        {{ (int) $product['stock'] > 0 ? '● In stock' : '● Out of stock' }}
                                    </p>
                                @endif

                                @if (isset($product['id']))
                                    <a href="{{ route('products.show', $product['id']) }}"
                                       class="mt-auto pt-3 text-sm font-bold text-[#0FA968] transition hover:text-[#087F4F]">
                                        View Product →
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

        @elseif (isset($result) && is_array($result) && (empty($result['success']) || empty($result['recommendations'])))
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                <h3 class="font-semibold text-amber-900">No recommendations available</h3>
                <p class="mt-1 text-sm text-amber-800">
                    We couldn't generate recommendations just now. Please try again.
                </p>
            </div>
        @endif

        <div class="mt-10 rounded-xl border border-green-100 bg-green-50/70 px-5 py-4 text-center">
            <p class="text-sm text-green-800">
                <span class="font-bold">FitElite</span> · Your fitness journey, your way.
            </p>
        </div>

    </div>
</div>
@endsection
