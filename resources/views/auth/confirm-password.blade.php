
@extends('layouts.customers')

@section('title', 'FitElite — Confirm Password')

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
                    Account Security
                </p>

                <h1 class="font-display text-5xl sm:text-6xl leading-[1.05] mb-6">
                    YOUR<br>
                    SECURITY<br>
                    <span class="text-[var(--fe-emerald)]">MATTERS.</span>
                </h1>

                <p class="text-white/50 text-sm leading-relaxed max-w-sm">
                    We take your account security seriously.
                    Confirm your identity to continue accessing
                    protected areas of your FitElite account.
                </p>

            </div>

            <div class="relative z-10 mt-12 pt-6 border-t border-white/10">
                <p class="font-heading text-xs uppercase tracking-widest text-white/40">
                    Train Harder. Go Further.
                </p>
            </div>

        </div>

        {{-- RIGHT: CONFIRM PASSWORD --}}
        <div class="p-8 sm:p-12 lg:p-14 flex flex-col justify-center">

            <div class="mb-8">

                <div class="w-14 h-14 rounded-2xl bg-[var(--fe-emerald-100)] flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm10-11V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>

                <p class="text-xs uppercase tracking-[0.2em] font-heading font-semibold text-[var(--fe-emerald-dk)] mb-3">
                    Secure Verification
                </p>

                <h2 class="font-display text-4xl sm:text-5xl text-[var(--fe-ink)]">
                    Verify It's You.
                </h2>

                <p class="text-sm text-[var(--fe-ink)]/50 mt-4 leading-relaxed">
                    This is a secure area of FitElite. Please enter
                    your account password to confirm your identity
                    before continuing.
                </p>

            </div>

            <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="password" class="block text-sm font-heading font-semibold text-[var(--fe-ink)] mb-2">
                        Account Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autofocus
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="w-full h-12 px-4 rounded-xl border border-[var(--fe-line)] bg-[var(--fe-cloud)]/40 text-sm text-[var(--fe-ink)] outline-none focus:border-[var(--fe-emerald)] focus:ring-2 focus:ring-[var(--fe-emerald)]/10 transition"
                    >

                    @error('password')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full py-3.5 rounded-xl bg-[var(--fe-emerald)] text-white font-heading font-semibold text-sm hover:bg-[var(--fe-emerald-dk)] transition shadow-lg shadow-[var(--fe-emerald)]/15 flex items-center justify-center gap-2"
                >
                    Confirm Password

                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </button>

            </form>

            <div class="mt-7 pt-6 border-t border-[var(--fe-line)] text-center">
                <a href="{{ route('customers.dashboard') }}"
                   class="text-sm font-heading font-semibold text-[var(--fe-emerald-dk)] hover:underline">
                    ← Back to Dashboard
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
