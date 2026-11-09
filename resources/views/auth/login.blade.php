
@extends('layouts.customers')

@section('title', 'FitElite — Login')

@section('content')

<div class="min-h-[75vh] flex items-center justify-center px-4 sm:px-6 py-12 bg-[var(--fe-cloud)]">

    <div class="w-full max-w-5xl grid grid-cols-1 md:grid-cols-2 bg-white rounded-3xl overflow-hidden border border-[var(--fe-line)] shadow-xl">

        {{-- LEFT: BRAND PANEL --}}
        <div class="relative bg-[var(--fe-ink)] text-white p-8 sm:p-12 flex flex-col justify-between overflow-hidden min-h-[400px]">

            <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full border-[35px] border-white/[0.04]"></div>
            <div class="absolute -bottom-20 -left-16 w-72 h-72 rounded-full border-[35px] border-[var(--fe-emerald)]/10"></div>

            <div class="relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-[var(--fe-emerald)] flex items-center justify-center mb-10">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 2L4 14h7l-1 8 10-12h-7l1-8z"/>
                    </svg>
                </div>

                <p class="text-[var(--fe-emerald)] text-xs font-heading uppercase tracking-[0.3em] mb-4">
                    Welcome to FitElite
                </p>

                <h1 class="font-display text-5xl sm:text-6xl leading-[1.05] mb-6">
                    YOUR NEXT<br>
                    <span class="text-[var(--fe-emerald)]">PR STARTS</span><br>
                    HERE.
                </h1>

                <p class="text-white/50 text-sm leading-relaxed max-w-sm">
                    Your fitness journey deserves the right gear.
                    Sign in to access your orders, wishlist, personalized
                    recommendations and more.
                </p>
            </div>

            <div class="relative z-10 mt-12 pt-6 border-t border-white/10">
                <p class="font-heading text-xs uppercase tracking-widest text-white/40">
                    Train Harder. Go Further.
                </p>
            </div>
        </div>

        {{-- RIGHT: LOGIN FORM --}}
        <div class="p-8 sm:p-12 lg:p-14 flex flex-col justify-center">

            <div class="mb-8">
                <p class="text-xs uppercase tracking-[0.2em] font-heading font-semibold text-[var(--fe-emerald-dk)] mb-3">
                    Member Access
                </p>

                <h2 class="font-display text-4xl sm:text-5xl text-[var(--fe-ink)]">
                    Welcome Back.
                </h2>

                <p class="text-sm text-[var(--fe-ink)]/50 mt-3">
                    Enter your details to access your FitElite account.
                </p>
            </div>

            {{-- SESSION STATUS --}}
            @if (session('status'))
                <div class="mb-5 p-3 rounded-xl bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)] text-sm">
                    {{ session('status') }}
                </div>
            @endif

            {{-- LOGIN FORM --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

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
                        autofocus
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
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="text-sm font-heading font-semibold text-[var(--fe-ink)]">
                            Password
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-xs font-heading text-[var(--fe-emerald-dk)] hover:underline">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="w-full h-12 px-4 rounded-xl border border-[var(--fe-line)] bg-[var(--fe-cloud)]/40 text-sm text-[var(--fe-ink)] outline-none focus:border-[var(--fe-emerald)] focus:ring-2 focus:ring-[var(--fe-emerald)]/10 transition"
                    >

                    @error('password')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- REMEMBER ME --}}
                <div class="flex items-center">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="w-4 h-4 rounded border-[var(--fe-line)] text-[var(--fe-emerald)] focus:ring-[var(--fe-emerald)]"
                    >

                    <label for="remember_me" class="ml-2 text-sm text-[var(--fe-ink)]/60">
                        Remember me
                    </label>
                </div>

                {{-- SUBMIT --}}
                <button
                    type="submit"
                    class="w-full h-13 py-3.5 rounded-xl bg-[var(--fe-emerald)] text-white font-heading font-semibold text-sm hover:bg-[var(--fe-emerald-dk)] transition shadow-lg shadow-[var(--fe-emerald)]/15 flex items-center justify-center gap-2"
                >
                    Sign In

                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </button>

            </form>

            {{-- REGISTER LINK --}}
            <div class="mt-8 pt-6 border-t border-[var(--fe-line)] text-center">
                <p class="text-sm text-[var(--fe-ink)]/50">
                    Don't have an account?

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="font-heading font-semibold text-[var(--fe-emerald-dk)] hover:underline">
                            Create Account
                        </a>
                    @endif
                </p>
            </div>

        </div>
    </div>
</div>

@endsection
