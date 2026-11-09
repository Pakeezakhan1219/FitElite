
@extends('layouts.customers')

@section('title', 'FitElite — Create Account')

@section('content')

<div class="min-h-[75vh] flex items-center justify-center px-4 sm:px-6 py-12 bg-[var(--fe-cloud)]">

    <div class="w-full max-w-5xl grid grid-cols-1 md:grid-cols-2 bg-white rounded-3xl overflow-hidden border border-[var(--fe-line)] shadow-xl">

        {{-- LEFT: BRAND PANEL --}}
        <div class="relative bg-[var(--fe-ink)] text-white p-8 sm:p-12 flex flex-col justify-between overflow-hidden min-h-[450px]">

            <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full border-[35px] border-white/[0.04]"></div>
            <div class="absolute -bottom-20 -left-16 w-72 h-72 rounded-full border-[35px] border-[var(--fe-emerald)]/10"></div>

            <div class="relative z-10">

                <div class="w-14 h-14 rounded-2xl bg-[var(--fe-emerald)] flex items-center justify-center mb-10">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 2L4 14h7l-1 8 10-12h-7l1-8z"/>
                    </svg>
                </div>

                <p class="text-[var(--fe-emerald)] text-xs font-heading uppercase tracking-[0.3em] mb-4">
                    Join FitElite
                </p>

                <h1 class="font-display text-5xl sm:text-6xl leading-[1.05] mb-6">
                    YOUR<br>
                    JOURNEY.<br>
                    <span class="text-[var(--fe-emerald)]">YOUR RULES.</span>
                </h1>

                <p class="text-white/50 text-sm leading-relaxed max-w-sm">
                    Create your FitElite account and discover premium
                    fitness gear, personalized recommendations,
                    exclusive features and more.
                </p>

            </div>

            <div class="relative z-10 mt-12 pt-6 border-t border-white/10">
                <p class="font-heading text-xs uppercase tracking-widest text-white/40">
                    Train Harder. Go Further.
                </p>
            </div>

        </div>

        {{-- RIGHT: REGISTER FORM --}}
        <div class="p-8 sm:p-12 lg:p-14 flex flex-col justify-center">

            <div class="mb-7">

                <p class="text-xs uppercase tracking-[0.2em] font-heading font-semibold text-[var(--fe-emerald-dk)] mb-3">
                    Get Started
                </p>

                <h2 class="font-display text-4xl sm:text-5xl text-[var(--fe-ink)]">
                    Create Account.
                </h2>

                <p class="text-sm text-[var(--fe-ink)]/50 mt-3">
                    Join the FitElite community. It only takes a minute.
                </p>

            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                {{-- NAME --}}
                <div>
                    <label for="name" class="block text-sm font-heading font-semibold text-[var(--fe-ink)] mb-2">
                        Full Name
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Enter your full name"
                        class="w-full h-12 px-4 rounded-xl border border-[var(--fe-line)] bg-[var(--fe-cloud)]/40 text-sm text-[var(--fe-ink)] outline-none focus:border-[var(--fe-emerald)] focus:ring-2 focus:ring-[var(--fe-emerald)]/10 transition"
                    >

                    @error('name')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div>
                    <label for="email" class="block text-sm font-heading font-semibold text-[var(--fe-ink)] mb-2">
                        Email Address
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        placeholder="you@example.com"
                        class="w-full h-12 px-4 rounded-xl border border-[var(--fe-line)] bg-[var(--fe-cloud)]/40 text-sm text-[var(--fe-ink)] outline-none focus:border-[var(--fe-emerald)] focus:ring-2 focus:ring-[var(--fe-emerald)]/10 transition"
                    >

                    @error('email')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div>
                    <label for="password" class="block text-sm font-heading font-semibold text-[var(--fe-ink)] mb-2">
                        Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Create a password"
                        class="w-full h-12 px-4 rounded-xl border border-[var(--fe-line)] bg-[var(--fe-cloud)]/40 text-sm text-[var(--fe-ink)] outline-none focus:border-[var(--fe-emerald)] focus:ring-2 focus:ring-[var(--fe-emerald)]/10 transition"
                    >

                    @error('password')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- CONFIRM PASSWORD --}}
                <div>
                    <label for="password_confirmation" class="block text-sm font-heading font-semibold text-[var(--fe-ink)] mb-2">
                        Confirm Password
                    </label>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Re-enter your password"
                        class="w-full h-12 px-4 rounded-xl border border-[var(--fe-line)] bg-[var(--fe-cloud)]/40 text-sm text-[var(--fe-ink)] outline-none focus:border-[var(--fe-emerald)] focus:ring-2 focus:ring-[var(--fe-emerald)]/10 transition"
                    >

                    @error('password_confirmation')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- REGISTER BUTTON --}}
                <button
                    type="submit"
                    class="w-full py-3.5 rounded-xl bg-[var(--fe-emerald)] text-white font-heading font-semibold text-sm hover:bg-[var(--fe-emerald-dk)] transition shadow-lg shadow-[var(--fe-emerald)]/15 flex items-center justify-center gap-2"
                >
                    Create My Account

                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </button>

            </form>

            {{-- LOGIN LINK --}}
            <div class="mt-7 pt-6 border-t border-[var(--fe-line)] text-center">

                <p class="text-sm text-[var(--fe-ink)]/50">
                    Already have an account?

                    <a href="{{ route('login') }}"
                       class="font-heading font-semibold text-[var(--fe-emerald-dk)] hover:underline">
                        Sign In
                    </a>
                </p>

            </div>

        </div>

    </div>

</div>

@endsection
