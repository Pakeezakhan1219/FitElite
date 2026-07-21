@extends('layouts.customers')

@section('title', 'Contact & About')

@section('content')


    <div class="bg-[var(--fe-cloud)] min-h-screen">

        {{-- Header --}}
        <div class="relative overflow-hidden" style="background: var(--fe-ink);">
            <div class="absolute inset-0 opacity-90"
                style="background: linear-gradient(120deg, var(--fe-ink) 0%, var(--fe-charcoal) 100%);"></div>
            <div class="relative max-w-6xl mx-auto px-4 sm:px-6 pt-14 pb-16 text-center">
                <p class="font-heading text-sm uppercase tracking-widest text-[var(--fe-emerald)] mb-3">FitElite</p>
                <h1 class="font-display text-5xl sm:text-6xl text-white tracking-wide mb-3">ABOUT &amp; CONTACT</h1>
                <p class="text-white/60 max-w-xl mx-auto">Everything you need to know about who runs FitElite and how to
                    reach us.</p>
            </div>
            <div class="h-1.5 w-full"
                style="background: linear-gradient(90deg, var(--fe-emerald) 0%, var(--fe-blue) 100%); clip-path: polygon(0 0, 100% 0, 97% 100%, 0% 100%);">
            </div>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 space-y-10">

            {{-- About section --}}
            {{-- ================= ABOUT FITELITE ================= --}}
            <section id="about" class="bg-[var(--fe-cloud)] py-20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                    <div class="grid lg:grid-cols-2 gap-12 items-center">

                        {{-- Left Content --}}
                        <div>
                            <p class="font-heading text-xs uppercase tracking-[0.2em] text-[var(--fe-emerald-dk)] mb-3">
                                About FitElite
                            </p>

                            <h2 class="font-display text-4xl sm:text-5xl mb-6">
                                Your Trusted Fitness & Sports Store
                            </h2>

                            <p class="text-[var(--fe-ink)]/70 leading-8 mb-6">
                                FitElite is a modern fitness and sports e-commerce platform created to
                                inspire healthier lifestyles by providing premium-quality fitness
                                equipment, sports accessories, athletic apparel, and nutrition products.
                                Whether you're a beginner or a professional athlete, we help you find
                                everything you need to achieve your fitness goals.
                            </p>

                            <p class="text-[var(--fe-ink)]/70 leading-8 mb-8">
                                Our platform combines quality products with intelligent features such as
                                AI-powered recommendations, BMI calculation, personalized fitness
                                guidance, and a secure shopping experience. At FitElite, we believe that
                                every workout starts with the right equipment and the right motivation.
                            </p>

                            <div class="grid grid-cols-2 gap-5">

                                <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-5">
                                    <h3 class="font-heading text-3xl text-[var(--fe-emerald)] font-bold">
                                        500+
                                    </h3>
                                    <p class="text-sm text-[var(--fe-ink)]/60 mt-1">
                                        Premium Products
                                    </p>
                                </div>

                                <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-5">
                                    <h3 class="font-heading text-3xl text-[var(--fe-emerald)] font-bold">
                                        10K+
                                    </h3>
                                    <p class="text-sm text-[var(--fe-ink)]/60 mt-1">
                                        Happy Customers
                                    </p>
                                </div>

                                <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-5">
                                    <h3 class="font-heading text-3xl text-[var(--fe-emerald)] font-bold">
                                        24/7
                                    </h3>
                                    <p class="text-sm text-[var(--fe-ink)]/60 mt-1">
                                        Customer Support
                                    </p>
                                </div>

                                <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-5">
                                    <h3 class="font-heading text-3xl text-[var(--fe-emerald)] font-bold">
                                        100%
                                    </h3>
                                    <p class="text-sm text-[var(--fe-ink)]/60 mt-1">
                                        Secure Shopping
                                    </p>
                                </div>

                            </div>
                        </div>

                        {{-- Right Image --}}
                        <div class="relative">

                            <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1200&q=80"
                                alt="About FitElite" class="rounded-3xl w-full h-[600px] object-cover shadow-xl">

                            <div class="absolute bottom-6 left-6 bg-white rounded-2xl shadow-xl p-6 max-w-xs">
                                <p class="font-heading text-lg font-semibold mb-2">
                                    Our Mission
                                </p>

                                <p class="text-sm text-[var(--fe-ink)]/60 leading-6">
                                    To empower every individual with premium fitness products,
                                    innovative technology, and reliable service that make achieving
                                    health and fitness goals easier than ever.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>
            </section>

            <div class="grid md:grid-cols-2 gap-6">

                {{-- Admin / site contact card --}}
                <section class="bg-white border rounded-xl p-6 sm:p-8" style="border-color: var(--fe-line);">
                    <h2 class="font-heading text-lg text-[var(--fe-ink)] mb-5">Site administration</h2>

                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="w-9 h-9 shrink-0 rounded-lg flex items-center justify-center"
                                style="background: var(--fe-emerald-100);">
                                <svg class="w-4 h-4" style="color: var(--fe-emerald);" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-[var(--fe-ink)]">Admin name</p>
                                <p class="text-sm text-[var(--fe-ink)]/60">FitElite Team</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <div class="w-9 h-9 shrink-0 rounded-lg flex items-center justify-center"
                                style="background: var(--fe-emerald-100);">
                                <svg class="w-4 h-4" style="color: var(--fe-emerald);" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-[var(--fe-ink)]">Admin email</p>
                                <a href="mailto:admin@fitelite.com"
                                    class="text-sm text-[var(--fe-ink)]/60 hover:text-[var(--fe-emerald)] transition">admin@fitelite.com</a>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <div class="w-9 h-9 shrink-0 rounded-lg flex items-center justify-center"
                                style="background: var(--fe-emerald-100);">
                                <svg class="w-4 h-4" style="color: var(--fe-emerald);" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-[var(--fe-ink)]">Admin phone</p>
                                <a href="tel:+92210000000"
                                    class="text-sm text-[var(--fe-ink)]/60 hover:text-[var(--fe-emerald)] transition">+92 21
                                    0000 000</a>
                            </div>
                        </li>
                    </ul>
                </section>

                {{-- Website / support info card --}}
                <section class="bg-white border rounded-xl p-6 sm:p-8" style="border-color: var(--fe-line);">
                    <h2 class="font-heading text-lg text-[var(--fe-ink)] mb-5">Website &amp; support</h2>

                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="w-9 h-9 shrink-0 rounded-lg flex items-center justify-center"
                                style="background: var(--fe-blue-100);">
                                <svg class="w-4 h-4" style="color: var(--fe-blue);" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-[var(--fe-ink)]">Support email</p>
                                <a href="mailto:support@fitelite.com"
                                    class="text-sm text-[var(--fe-ink)]/60 hover:text-[var(--fe-blue)] transition">support@fitelite.com</a>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <div class="w-9 h-9 shrink-0 rounded-lg flex items-center justify-center"
                                style="background: var(--fe-blue-100);">
                                <svg class="w-4 h-4" style="color: var(--fe-blue);" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-[var(--fe-ink)]">Support hours</p>
                                <p class="text-sm text-[var(--fe-ink)]/60">Mon&ndash;Sat, 9am&ndash;7pm</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <div class="w-9 h-9 shrink-0 rounded-lg flex items-center justify-center"
                                style="background: var(--fe-blue-100);">
                                <svg class="w-4 h-4" style="color: var(--fe-blue);" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-[var(--fe-ink)]">Location</p>
                                <p class="text-sm text-[var(--fe-ink)]/60">Karachi, Pakistan</p>
                            </div>
                        </li>
                    </ul>
                </section>
            </div>

            {{-- Social links --}}
            <section class="bg-white border rounded-xl p-6 sm:p-8 text-center" style="border-color: var(--fe-line);">
                <h2 class="font-heading text-lg text-[var(--fe-ink)] mb-4">Follow FitElite</h2>
                <div class="flex items-center justify-center gap-4">
                    <a href="#"
                        class="w-10 h-10 rounded-full flex items-center justify-center transition hover:opacity-80"
                        style="background: var(--fe-cloud);">
                        <svg class="w-5 h-5 text-[var(--fe-ink)]/70" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.1 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0022 12z" />
                        </svg>
                    </a>
                    <a href="#"
                        class="w-10 h-10 rounded-full flex items-center justify-center transition hover:opacity-80"
                        style="background: var(--fe-cloud);">
                        <svg class="w-5 h-5 text-[var(--fe-ink)]/70" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.2c3.2 0 3.6 0 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.25.07 1.6.07 4.81s-.01 3.56-.07 4.81c-.15 3.23-1.66 4.77-4.92 4.92-1.25.06-1.64.07-4.85.07s-3.6-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92-.06-1.25-.07-1.6-.07-4.81s.02-3.56.07-4.81C2.36 3.96 3.88 2.42 7.15 2.27 8.4 2.2 8.8 2.2 12 2.2zm0 3.15a6.65 6.65 0 100 13.3 6.65 6.65 0 000-13.3zm0 10.97a4.32 4.32 0 110-8.64 4.32 4.32 0 010 8.64zm6.9-11.24a1.55 1.55 0 11-3.1 0 1.55 1.55 0 013.1 0z" />
                        </svg>
                    </a>
                    <a href="#"
                        class="w-10 h-10 rounded-full flex items-center justify-center transition hover:opacity-80"
                        style="background: var(--fe-cloud);">
                        <svg class="w-5 h-5 text-[var(--fe-ink)]/70" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M22.46 6c-.77.35-1.6.58-2.46.69.89-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05a4.28 4.28 0 00-7.29 3.9A12.14 12.14 0 013.15 4.9a4.28 4.28 0 001.32 5.71c-.7-.02-1.36-.21-1.94-.53v.05c0 2.08 1.48 3.82 3.44 4.21-.36.1-.74.15-1.13.15-.28 0-.55-.03-.81-.08.55 1.71 2.14 2.95 4.03 2.99A8.6 8.6 0 012 19.55a12.13 12.13 0 006.56 1.92c7.88 0 12.19-6.53 12.19-12.19l-.01-.55c.84-.6 1.56-1.36 2.13-2.22z" />
                        </svg>
                    </a>
                </div>
            </section>
        </div>
    </div>
@endsection
