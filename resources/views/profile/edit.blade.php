@extends('layouts.customers')

@section('title', 'My Profile')

@section('content')

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="mb-10">
            <p class="font-heading text-xs uppercase tracking-[0.2em] text-[var(--fe-emerald-dk)] mb-2">
                Account
            </p>

            <h1 class="font-display text-4xl sm:text-5xl">
                My Profile
            </h1>

            <p class="text-sm text-[var(--fe-ink)]/50 mt-3 max-w-xl">
                Manage your account information, password, and security settings.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

            {{-- ================= LEFT: STICKY SECTION NAV ================= --}}
            <aside class="lg:col-span-1">
                <nav
                    class="lg:sticky lg:top-24 bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-2 flex lg:flex-col gap-1 overflow-x-auto lg:overflow-visible">
                    <a href="#profile-information"
                        class="flex items-center gap-2.5 px-4 py-3 rounded-xl text-sm font-heading font-medium text-[var(--fe-ink)] hover:bg-[var(--fe-cloud)] transition shrink-0">
                        <svg class="w-4 h-4 text-[var(--fe-ink)]/40" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profile Info
                    </a>
                    <a href="#password"
                        class="flex items-center gap-2.5 px-4 py-3 rounded-xl text-sm font-heading font-medium text-[var(--fe-ink)] hover:bg-[var(--fe-cloud)] transition shrink-0">
                        <svg class="w-4 h-4 text-[var(--fe-ink)]/40" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Password
                    </a>
                    <a href="#delete-account"
                        class="flex items-center gap-2.5 px-4 py-3 rounded-xl text-sm font-heading font-medium text-[var(--fe-red)] hover:bg-red-50 transition shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16" />
                        </svg>
                        Delete Account
                    </a>
                </nav>
            </aside>

            {{-- ================= RIGHT: SECTIONS ================= --}}
            <div class="lg:col-span-3 space-y-6">

                <section id="profile-information"
                    class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6 sm:p-8 scroll-mt-24">
                    @include('profile.partials.update-profile-information-form')
                </section>

                <section id="password"
                    class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6 sm:p-8 scroll-mt-24">
                    @include('profile.partials.update-password-form')
                </section>

                {{-- Danger zone — visually separated so a destructive action never blends in with routine settings --}}
                <section id="delete-account" class="bg-white rounded-2xl border-2 shadow-sm p-6 sm:p-8 scroll-mt-24"
                    style="border-color: var(--fe-red);">
                    <div class="flex items-center gap-2 mb-1">
                        <svg class="w-4 h-4" style="color: var(--fe-red);" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="font-heading text-xs uppercase tracking-[0.15em]" style="color: var(--fe-red);">Danger
                            Zone</p>
                    </div>
                    @include('profile.partials.delete-user-form')
                </section>

            </div>
        </div>
    </div>

@endsection
