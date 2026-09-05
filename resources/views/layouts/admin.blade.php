<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — FitElite Admin</title>

    {{-- CSRF token available to every admin view for AJAX / fetch calls --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- ============ FONTS ============
         Bebas Neue  -> big numbers / stat figures (condensed, athletic)
         Space Grotesk -> headings, nav, buttons (geometric, dashboard UI)
         Inter        -> body copy, table text, form labels
    --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Tailwind build — swap for @vite(['resources/css/app.css','resources/js/app.js']) once your pipeline is wired up --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Bebas Neue"', 'sans-serif'],
                        heading: ['"Space Grotesk"', 'sans-serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    {{-- Alpine.js — powers the sidebar toggle, dropdowns and modals without Vue/React/Livewire --}}
    <script src="//unpkg.com/alpinejs" defer></script>

    {{-- ============ FITELITE BRAND TOKENS ============ --}}
    <style>
        :root {
            --fe-ink: #0A0E0C;
            /* near-black, primary dark surface   */
            --fe-charcoal: #171C1A;
            /* secondary dark surface / cards     */
            --fe-charcoal-2: #212622;
            /* hover / raised dark surface        */
            --fe-cloud: #F7F8F6;
            /* app background                     */
            --fe-line: #E7E9E6;
            /* light hairline border              */
            --fe-emerald: #0FA968;
            /* primary brand action               */
            --fe-emerald-dk: #0B7A4E;
            /* hover / pressed                    */
            --fe-emerald-100: #E4F6ED;
            /* emerald tint bg                    */
            --fe-blue: #2F6FED;
            /* secondary accent                   */
            --fe-blue-100: #E8EEFE;
            --fe-amber: #D97706;
            /* warnings                           */
            --fe-red: #DC2626;
            /* destructive / errors               */
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--fe-cloud);
        }

        .font-display {
            font-family: 'Bebas Neue', sans-serif;
            letter-spacing: .02em;
        }

        .font-heading {
            font-family: 'Space Grotesk', sans-serif;
        }

        /* glassmorphic topbar */
        .fe-glass {
            background: rgba(10, 14, 12, 0.72);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        /* signature accent: diagonal speed-cut used once, behind the sidebar logo mark */
        .fe-speedcut {
            background: linear-gradient(100deg, var(--fe-emerald) 0%, var(--fe-blue) 130%);
            clip-path: polygon(0 0, 100% 0, 88% 100%, 0% 100%);
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-thumb {
            background: #D3D7D2;
            border-radius: 99px;
        }
    </style>

    @stack('styles')
</head>

<body class="text-[var(--fe-ink)] antialiased" x-data="{ sidebarOpen: false }">

    {{-- ================= MOBILE SIDEBAR OVERLAY ================= --}}
    <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-40 bg-black/50 lg:hidden" @click="sidebarOpen = false"
        x-transition.opacity></div>

    <div class="flex min-h-screen">

        {{-- ================= SIDEBAR ================= --}}
        <aside
            class="fixed z-50 inset-y-0 left-0 w-72 bg-[var(--fe-ink)] text-white flex flex-col
                   transform transition-transform duration-300 lg:translate-x-0 lg:static lg:flex"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            {{-- Logo / brand mark --}}
            <div class="relative flex items-center gap-3 px-6 h-20 overflow-hidden border-b border-white/10">
                <div class="fe-speedcut absolute inset-0 opacity-10"></div>
                <div
                    class="relative w-10 h-10 rounded-xl bg-[var(--fe-emerald)] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div class="relative leading-none">
                    <p class="font-display text-2xl tracking-wide">FIT<span
                            class="text-[var(--fe-emerald)]">ELITE</span></p>
                    <p class="font-heading text-[10px] uppercase tracking-[0.2em] text-white/50">Admin Console</p>
                </div>
            </div>

            {{-- Primary navigation --}}
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                <p class="px-3 mb-2 font-heading text-[11px] uppercase tracking-widest text-white/40">Overview</p>

                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-heading text-sm transition
                          {{ request()->routeIs('admin.dashboard') ? 'bg-[var(--fe-emerald)] text-white shadow-lg shadow-emerald-900/30' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>

                <p class="px-3 mt-6 mb-2 font-heading text-[11px] uppercase tracking-widest text-white/40">Catalog</p>

                <a href="{{ route('admin.categories.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-heading text-sm transition
                          {{ request()->routeIs('categories.*') ? 'bg-[var(--fe-emerald)] text-white shadow-lg shadow-emerald-900/30' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                    Categories
                </a>

                <a href="{{ route('admin.products.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-heading text-sm transition
                          {{ request()->routeIs('products.*') ? 'bg-[var(--fe-emerald)] text-white shadow-lg shadow-emerald-900/30' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Products
                </a>

                <p class="px-3 mt-6 mb-2 font-heading text-[11px] uppercase tracking-widest text-white/40">Sales</p>

                <a href="{{ route('admin.orders.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-heading text-sm transition
                          {{ request()->routeIs('admin.orders.*') ? 'bg-[var(--fe-emerald)] text-white shadow-lg shadow-emerald-900/30' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 2a1 1 0 00-1 1v1H6a2 2 0 00-2 2v13a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2V3a1 1 0 00-1-1H9zM7 8h10M7 12h10M7 16h6" />
                    </svg>
                    Orders
                </a>

                {{-- Reserved slot for upcoming AI + analytics modules — keeps nav stable when they ship --}}
                <p class="px-3 mt-6 mb-2 font-heading text-[11px] uppercase tracking-widest text-white/40">Coming soon
                </p>
                <span
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-heading text-sm text-white/30 cursor-not-allowed">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                    Sales Analytics
                    <span class="ml-auto text-[10px] px-2 py-0.5 rounded-full bg-white/10">Soon</span>
                </span>
            </nav>

            {{-- Admin identity + logout --}}
            <div class="px-4 py-5 border-t border-white/10">
                <div class="flex items-center gap-3 px-2 mb-3">
                    <img src="{{ auth()->user()->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name ?? 'Admin') . '&background=0FA968&color=fff' }}"
                        alt="Admin avatar" class="w-9 h-9 rounded-full object-cover">
                    <div class="min-w-0">
                        <p class="text-sm font-heading font-semibold truncate">
                            {{ auth()->user()->name ?? 'Admin User' }}</p>
                        <p class="text-xs text-white/40 truncate">{{ auth()->user()->email ?? 'admin@fitelite.com' }}
                        </p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl font-heading text-sm text-white/70 hover:bg-red-500/10 hover:text-red-400 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- ================= MAIN COLUMN ================= --}}
        <div class="flex-1 flex flex-col min-w-0 lg:pl-0">

            {{-- ============ TOPBAR ============ --}}
            <header class="sticky top-0 z-30 fe-glass text-white">
                <div class="flex items-center gap-4 px-4 sm:px-6 h-20">

                    {{-- Mobile menu toggle --}}
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 -ml-2 rounded-lg hover:bg-white/10">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    {{-- Search --}}
                    {{-- Search --}}
                    <div
                        class="hidden sm:flex flex-1 max-w-md items-center gap-2 bg-white/10 rounded-xl px-4 h-11 focus-within:ring-2 focus-within:ring-[var(--fe-emerald)] transition">
                        <svg style="width: 18px; height: 18px; min-width: 18px; max-width: 18px;" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                        </svg>

                        <input type="text" placeholder="Search products, orders, categories…"
                            class="bg-transparent outline-none text-sm placeholder-white/40 w-full">
                    </div>

                    <div class="flex-1 sm:hidden"></div>

                    {{-- Right cluster: notifications + profile --}}
                    <div class="flex items-center gap-2 ml-auto">

                        <a href="{{ route('admin.dashboard') }}" class="sm:hidden p-2 rounded-lg hover:bg-white/10">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                            </svg>
                        </a>

                        {{-- Notifications dropdown --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="relative p-2.5 rounded-xl hover:bg-white/10 transition">
                                <svg class="w-5.5 h-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                <span
                                    class="absolute top-1.5 right-2 w-2 h-2 rounded-full bg-[var(--fe-emerald)] ring-2 ring-[var(--fe-ink)]"></span>
                            </button>
                            <div x-show="open" x-cloak @click.outside="open=false" x-transition
                                class="absolute right-0 mt-2 w-80 bg-white text-[var(--fe-ink)] rounded-2xl shadow-2xl overflow-hidden">
                                <div
                                    class="px-4 py-3 border-b border-[var(--fe-line)] font-heading text-sm font-semibold">
                                    Notifications</div>
                                <div class="max-h-72 overflow-y-auto divide-y divide-[var(--fe-line)]">
                                    {{-- @foreach ($notifications as $notification) --}}
                                    <div class="px-4 py-3 hover:bg-[var(--fe-cloud)] text-sm">
                                        <p class="font-medium">New order received</p>
                                        <p class="text-[var(--fe-ink)]/50 text-xs mt-0.5">2 minutes ago</p>
                                    </div>
                                    {{-- @endforeach --}}
                                </div>
                            </div>
                        </div>

                        {{-- Profile dropdown --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-xl hover:bg-white/10 transition">
                                <img src="{{ auth()->user()->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name ?? 'Admin') . '&background=0FA968&color=fff' }}"
                                    class="w-8 h-8 rounded-full object-cover" alt="Profile">
                                <span
                                    class="hidden md:block text-sm font-heading">{{ auth()->user()->name ?? 'Admin User' }}</span>
                                <svg class="w-4 h-4 text-white/50" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" x-cloak @click.outside="open=false" x-transition
                                class="absolute right-0 mt-2 w-56 bg-white text-[var(--fe-ink)] rounded-2xl shadow-2xl overflow-hidden py-2">
                                <a href="{{ route('profile.edit') }}"
                                    class="block px-4 py-2.5 text-sm hover:bg-[var(--fe-cloud)]">My
                                    Profile</a>
                                <a href="#" class="block px-4 py-2.5 text-sm hover:bg-[var(--fe-cloud)]">Account
                                    Settings</a>
                                <div class="my-1 border-t border-[var(--fe-line)]"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- ============ FLASH ALERTS ============ --}}
            <div class="px-4 sm:px-6 pt-6">
                @if (session('success'))
                    <div
                        class="flex items-center gap-3 bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)] border border-[var(--fe-emerald)]/20 rounded-xl px-4 py-3 mb-4">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <p class="text-sm font-medium">{{ session('success') }}</p>
                    </div>
                @endif
                @if (session('error'))
                    <div
                        class="flex items-center gap-3 bg-red-50 text-red-700 border border-red-200 rounded-xl px-4 py-3 mb-4">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-sm font-medium">{{ session('error') }}</p>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-50 text-red-700 border border-red-200 rounded-xl px-4 py-3 mb-4">
                        <p class="text-sm font-semibold mb-1">Please fix the following:</p>
                        <ul class="list-disc list-inside text-sm space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- ============ PAGE HEADER SLOT ============ --}}
            <div class="px-4 sm:px-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                    <div>
                        <h1 class="font-heading text-2xl font-bold text-[var(--fe-ink)]">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-sm text-[var(--fe-ink)]/50 mt-1">@yield('page-subtitle')</p>
                    </div>
                    <div class="flex items-center gap-2">
                        @yield('page-actions')
                    </div>
                </div>
            </div>

            {{-- ============ MAIN CONTENT ============ --}}
            <main class="flex-1 px-4 sm:px-6 pb-12">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
