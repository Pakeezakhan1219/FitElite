@php
    use Darryldecode\Cart\Facades\CartFacade as Cart;
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FitElite — Fitness & Sports Gear')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <meta name="description" content="@yield('meta-description', 'Premium fitness and sports equipment, apparel and accessories.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- ============ FONTS ============ --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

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

    <script src="//unpkg.com/alpinejs" defer></script>

    {{-- ============ FITELITE BRAND TOKENS (shared with admin layout) ============ --}}
    <style>
        :root {
            --fe-ink: #0A0E0C;
            --fe-charcoal: #171C1A;
            --fe-cloud: #F7F8F6;
            --fe-line: #E7E9E6;
            --fe-emerald: #0FA968;
            --fe-emerald-dk: #0B7A4E;
            --fe-emerald-100: #E4F6ED;
            --fe-blue: #2F6FED;
            --fe-blue-100: #E8EEFE;
            --fe-amber: #D97706;
            --fe-red: #DC2626;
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

        .fe-glass {
            background: rgba(247, 248, 246, 0.75);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        /* signature accent: diagonal speed-cut band, used once at the hero/content seam */
        .fe-speedcut {
            background: linear-gradient(100deg, var(--fe-emerald) 0%, var(--fe-blue) 130%);
            clip-path: polygon(0 0, 100% 0, 0 100%);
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

<body class="text-[var(--fe-ink)] antialiased flex flex-col min-h-screen" x-data="{ mobileMenu: false, mobileSearch: false }">

    {{-- ================= ANNOUNCEMENT BAR ================= --}}
    <div class="bg-[var(--fe-ink)] text-white text-center text-xs sm:text-sm py-2 px-4 font-heading tracking-wide">
        Free shipping on orders over Rs. 5,000 — <span class="text-[var(--fe-emerald)]">Train harder, pay less.</span>
    </div>

    {{-- ================= NAVBAR ================= --}}
    <header class="sticky top-0 z-40 fe-glass border-b border-[var(--fe-line)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                    <div class="w-10 h-10 rounded-xl bg-[var(--fe-emerald)] flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="font-display text-2xl leading-none">FIT<span
                            class="text-[var(--fe-emerald)]">ELITE</span></span>
                </a>

                {{-- Primary nav (desktop) --}}
                <nav class="hidden lg:flex items-center gap-1 font-heading text-sm">
                    <a href="{{ route('home') }}"
                        class="px-4 py-2 rounded-lg {{ request()->routeIs('home') ? 'text-[var(--fe-emerald)]' : 'hover:text-[var(--fe-emerald)]' }} transition">Home</a>
                    <a href="{{ route('products.index') }}"
                        class="px-4 py-2 rounded-lg {{ request()->routeIs('customer.products.*') ? 'text-[var(--fe-emerald)]' : 'hover:text-[var(--fe-emerald)]' }} transition">Products</a>
                    <a href="{{ route('categories.index') }}#categories"
                        class="px-4 py-2 rounded-lg hover:text-[var(--fe-emerald)] transition">Categories</a>

                    <a href="{{ route('orders.index') }}"
                        class="px-4 py-2 rounded-lg {{ request()->routeIs('customer.orders.*') ? 'text-[var(--fe-emerald)]' : 'hover:text-[var(--fe-emerald)]' }} transition">My
                        Orders</a>
                    <a href="{{ route('contact.index') }}#about"
                        class="px-4 py-2 rounded-lg hover:text-[var(--fe-emerald)] transition">About</a>
                    <a href="{{ route('contact.index') }}#contact"
                        class="px-4 py-2 rounded-lg hover:text-[var(--fe-emerald)] transition">Contact</a>
                </nav>

                {{-- Right cluster --}}
                <div class="flex items-center gap-1 sm:gap-2">

                    {{-- Search (desktop) --}}
                    <div
                        class="hidden md:flex items-center bg-white border border-[var(--fe-line)] rounded-xl px-3 h-11 w-56 focus-within:ring-2 focus-within:ring-[var(--fe-emerald)] transition">
                        <svg class="w-5 h-5 text-[var(--fe-ink)]/40 shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                        </svg>
                        <input type="text" placeholder="Search gear…"
                            class="bg-transparent outline-none text-sm px-2 w-full">
                    </div>

                    {{-- Search (mobile toggle) --}}
                    <button @click="mobileSearch = !mobileSearch" class="md:hidden p-2.5 rounded-xl hover:bg-black/5">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                        </svg>
                    </button>

                    {{-- Wishlist — future route: customer.wishlist.index (not yet implemented) --}}
                    <a href="{{ route('wishlist.index') }}"
                        class="relative hidden sm:flex p-2.5 rounded-xl hover:bg-black/5">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4.318 6.318a4.5 4.5 0 010-6.364m0 6.364L12 14l7.682-7.682a4.5 4.5 0 10-6.364-6.364L12 1.272l-1.318-1.318a4.5 4.5 0 00-6.364 6.364z" />
                        </svg>
                        @if (($wishlistCount ?? 0) > 0)
                            <span
                                class="absolute -top-0.5 -right-0.5 w-[18px] h-[18px] flex items-center justify-center text-[10px] font-bold rounded-full bg-[var(--fe-emerald)] text-white">
                                {{ $wishlistCount }}
                                0
                            </span>
                        @endif
                    </a>

                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}" class="relative p-2.5 rounded-xl hover:bg-black/5">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        @if (Cart::getContent()->count() > 0)
                            <span
                                class="absolute -top-0.5 -right-0.5 w-5 h-5 flex items-center justify-center text-[10px] font-bold rounded-full bg-[var(--fe-emerald)] text-white">
                                {{ Cart::getContent()->count() }}
                                0
                            </span>
                        @endif
                    </a>

                    {{-- Auth: guest --}}
                    @guest
                        <div class="hidden sm:flex items-center gap-2 ml-1">
                            <a href="{{ route('login') }}"
                                class="px-4 py-2 rounded-xl font-heading text-sm hover:bg-black/5 transition">Login</a>
                            <a href="{{ route('register') }}"
                                class="px-4 py-2 rounded-xl font-heading text-sm bg-[var(--fe-ink)] text-white hover:bg-[var(--fe-emerald-dk)] transition">Register</a>
                        </div>
                    @else
                        {{-- Profile dropdown --}}
                        <div class="relative hidden sm:block" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="flex items-center gap-2 pl-1 pr-2 py-1 rounded-xl hover:bg-black/5">
                                <img src="{{ auth()->user()->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name ?? 'User') . '&background=0FA968&color=fff' }}"
                                    class="w-8 h-8 rounded-full object-cover" alt="Profile">
                                <svg class="w-4 h-4 text-[var(--fe-ink)]/50" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" x-cloak @click.outside="open=false" x-transition
                                class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-2xl border border-[var(--fe-line)] overflow-hidden py-2">
                                <a href="{{ route('profile.edit') }}"
                                    class="block px-4 py-2.5 text-sm hover:bg-[var(--fe-cloud)]">My
                                    Profile</a>
                                <a href="{{ route('orders.index') }}"
                                    class="block px-4 py-2.5 text-sm hover:bg-[var(--fe-cloud)]">My Orders</a>
                                <a href="{{ route('bmi.index') }}"
                                    class="block px-4 py-2.5 text-sm hover:bg-[var(--fe-cloud)]">Calculate BMI</a>
                                     <a href="{{ route('customers.dashboard') }}"
                                    class="block px-4 py-2.5 text-sm hover:bg-[var(--fe-cloud)]">My Dashboard</a>
                                <a href="{{ route('wishlist.index') }}"
                                    class="block px-4 py-2.5 text-sm hover:bg-[var(--fe-cloud)]">Wishlist</a>
                                    <a href="{{ route('fitness-matcher.index') }}"
                                    class="block px-4 py-2.5 text-sm hover:bg-[var(--fe-cloud)]">Fitness Goal matcher (personalized)</a>
                                <div class="my-1 border-t border-[var(--fe-line)]"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">Logout</button>
                                </form>
                            </div>
                        </div>
                    @endguest

                    {{-- Mobile menu toggle --}}
                    <button @click="mobileMenu = !mobileMenu" class="lg:hidden p-2.5 rounded-xl hover:bg-black/5">
                        <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileMenu" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile search bar --}}
            <div x-show="mobileSearch" x-cloak x-transition class="md:hidden pb-4">
                <div class="flex items-center bg-white border border-[var(--fe-line)] rounded-xl px-3 h-11">
                    <svg class="w-5 h-5 text-[var(--fe-ink)]/40 shrink-0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                    </svg>
                    <input type="text" placeholder="Search gear…"
                        class="bg-transparent outline-none text-sm px-2 w-full">
                </div>
            </div>
        </div>

        {{-- ================= MOBILE MENU ================= --}}
        <div x-show="mobileMenu" x-cloak x-transition class="lg:hidden border-t border-[var(--fe-line)] bg-white">
            <nav class="flex flex-col px-4 py-3 font-heading text-sm divide-y divide-[var(--fe-line)]">
                <a href="{{ route('home') }}" class="py-3">Home</a>
                <a href="{{ route('products.index') }}" class="py-3">Products</a>
                <a href="{{ route('home') }}#categories" class="py-3">Categories</a>
                <a href="{{ route('wishlist.index') }}" class="py-3">Wishlist</a>
                <a href="{{ route('orders.index') }}" class="py-3">My Orders</a>
                <a href="{{ route('contact.index') }}#about" class="py-3">About</a>
                <a href="{{ route('contact.index') }}#contact" class="py-3">Contact</a>
                @guest
                    <div class="flex gap-2 py-3">
                        <a href="{{ route('login') }}"
                            class="flex-1 text-center px-4 py-2.5 rounded-xl border border-[var(--fe-line)]">Login</a>
                        <a href="{{ route('register') }}"
                            class="flex-1 text-center px-4 py-2.5 rounded-xl bg-[var(--fe-ink)] text-white">Register</a>
                    </div>
                @else
                    <form method="POST" action="{{ route('logout') }}" class="py-3">
                        @csrf
                        <button type="submit" class="text-red-600">Logout</button>
                    </form>
                @endguest
            </nav>
        </div>
    </header>

    {{-- ================= FLASH ALERTS ================= --}}
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div
                class="flex items-center gap-3 bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)] border border-[var(--fe-emerald)]/20 rounded-xl px-4 py-3 mt-6">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div
                class="flex items-center gap-3 bg-red-50 text-red-700 border border-red-200 rounded-xl px-4 py-3 mt-6">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
        @endif
    </div>

    {{-- ================= PAGE CONTENT ================= --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- ================= FOOTER ================= --}}
    <footer class="bg-[var(--fe-ink)] text-white mt-20">

        {{-- Newsletter band --}}
        <div class="border-b border-white/10">
            <div
                class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 flex flex-col lg:flex-row items-center justify-between gap-6">
                <div class="text-center lg:text-left">
                    <p class="font-heading text-[11px] uppercase tracking-[0.2em] text-[var(--fe-emerald)] mb-2">Stay
                        in the loop</p>
                    <h3 class="font-display text-3xl">Get first access to drops &amp; deals</h3>
                </div>
                <form method="POST" action="#" class="flex w-full lg:w-auto max-w-md gap-2">
                    @csrf
                    <input type="email" name="email" required placeholder="you@example.com"
                        class="flex-1 bg-white/10 border border-white/15 rounded-xl px-4 h-12 text-sm placeholder-white/40 outline-none focus:ring-2 focus:ring-[var(--fe-emerald)]">
                    <button type="submit"
                        class="px-6 h-12 rounded-xl bg-[var(--fe-emerald)] font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition shrink-0">Subscribe</button>
                </form>
            </div>
        </div>

        {{-- Link columns --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-2 md:grid-cols-4 gap-10">
            <div class="col-span-2 md:col-span-1">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-9 h-9 rounded-lg bg-[var(--fe-emerald)] flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="font-display text-xl">FIT<span class="text-[var(--fe-emerald)]">ELITE</span></span>
                </div>
                <p class="text-sm text-white/50 leading-relaxed">Fitness and sports gear built for people who train
                    with intent.</p>
            </div>

            <div>
                <p class="font-heading text-sm font-semibold mb-4">Shop</p>
                <ul class="space-y-3 text-sm text-white/50">
                    <li><a href="{{ route('products.index') }}" class="hover:text-white transition">All Products</a>
                    </li>
                    <li><a href="{{ route('home') }}#categories" class="hover:text-white transition">Categories</a>
                    </li>
                    <li><a href="{{ route('wishlist.index') }}" class="hover:text-white transition">Wishlist</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">Cart</a></li>
                </ul>
            </div>

            <div>
                <p class="font-heading text-sm font-semibold mb-4">Account</p>
                <ul class="space-y-3 text-sm text-white/50">
                    <li><a href="{{ route('orders.index') }}" class="hover:text-white transition">My Orders</a></li>
                    <li><a href="#" class="hover:text-white transition">Profile Settings</a></li>
                    {{-- Reserved for upcoming AI + wellness tools --}}
                    <li><a href="{{ route('bmi.index') }}" class="hover:text-white transition">BMI Calculator <span
                                class="text-[10px] text-[var(--fe-emerald)]">Soon</span></a></li>
                    <li><a href="#" class="hover:text-white transition">AI Goal Matcher <span
                                class="text-[10px] text-[var(--fe-emerald)]">Soon</span></a></li>
                </ul>
            </div>

            <div>
                <p class="font-heading text-sm font-semibold mb-4">Company</p>
                <ul class="space-y-3 text-sm text-white/50">
                    <li><a href="{{ route('contact.index') }}#about" class="hover:text-white transition">About Us</a>
                    </li>
                    <li><a href="{{ route('contact.index') }}#contact"
                            class="hover:text-white transition">Contact</a></li>
                    <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-white transition">Terms of Service</a></li>
                </ul>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="border-t border-white/10">
            <div
                class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-white/40">&copy; {{ date('Y') }} FitElite. All rights reserved.</p>

                {{-- Social icons --}}
                <div class="flex items-center gap-3">
                    <a href="#"
                        class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[var(--fe-emerald)] transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M22 12a10 10 0 10-11.5 9.9v-7H8v-2.9h2.5V9.8c0-2.5 1.5-3.9 3.7-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.3c-1.2 0-1.6.8-1.6 1.6v1.9H16l-.4 2.9h-2.1v7A10 10 0 0022 12z" />
                        </svg>
                    </a>
                    <a href="#"
                        class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[var(--fe-emerald)] transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.2c2.7 0 3 0 4 .1 1 .1 1.7.2 2.3.5.6.2 1.1.6 1.6 1.1.5.5.8 1 1.1 1.6.3.6.4 1.3.5 2.3.1 1 .1 1.3.1 4s0 3-.1 4c-.1 1-.2 1.7-.5 2.3-.2.6-.6 1.1-1.1 1.6-.5.5-1 .8-1.6 1.1-.6.3-1.3.4-2.3.5-1 .1-1.3.1-4 .1s-3 0-4-.1c-1-.1-1.7-.2-2.3-.5-.6-.2-1.1-.6-1.6-1.1-.5-.5-.8-1-1.1-1.6-.3-.6-.4-1.3-.5-2.3-.1-1-.1-1.3-.1-4s0-3 .1-4c.1-1 .2-1.7.5-2.3.2-.6.6-1.1 1.1-1.6.5-.5 1-.8 1.6-1.1.6-.3 1.3-.4 2.3-.5 1-.1 1.3-.1 4-.1zM12 0C9.3 0 8.9 0 7.9.1c-1 .1-1.8.2-2.4.5-.7.3-1.3.6-1.9 1.2C3 2.4 2.6 3 2.4 3.7c-.3.6-.4 1.4-.5 2.4C1.8 7.1 1.8 7.4 1.8 12s0 4.9.1 5.9c.1 1 .2 1.8.5 2.4.3.7.6 1.3 1.2 1.9.6.6 1.2.9 1.9 1.2.6.3 1.4.4 2.4.5 1 .1 1.4.1 4 .1s3 0 4-.1c1-.1 1.8-.2 2.4-.5.7-.3 1.3-.6 1.9-1.2.6-.6.9-1.2 1.2-1.9.3-.6.4-1.4.5-2.4.1-1 .1-1.4.1-5.9s0-4.9-.1-5.9c-.1-1-.2-1.8-.5-2.4-.3-.7-.6-1.3-1.2-1.9-.6-.6-1.2-.9-1.9-1.2-.6-.3-1.4-.4-2.4-.5C15.1 0 14.7 0 12 0z" />
                            <path
                                d="M12 5.8a6.2 6.2 0 100 12.4 6.2 6.2 0 000-12.4zm0 10.2a4 4 0 110-8 4 4 0 010 8zM18.4 5.6a1.4 1.4 0 11-2.8 0 1.4 1.4 0 012.8 0z" />
                        </svg>
                    </a>
                    <a href="#"
                        class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[var(--fe-emerald)] transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M23 4.5c-.8.4-1.7.6-2.6.8a4.6 4.6 0 002-2.5c-.9.5-1.8.9-2.9 1.1a4.5 4.5 0 00-7.7 4.1A12.9 12.9 0 013 3.6a4.5 4.5 0 001.4 6 4.4 4.4 0 01-2-.6v.1c0 2.2 1.5 4 3.6 4.4a4.5 4.5 0 01-2 .1 4.5 4.5 0 004.2 3.1A9 9 0 012 18.6 12.8 12.8 0 009 20.6c8.4 0 13-7 13-13v-.6c.9-.6 1.6-1.4 2-2.5z" />
                        </svg>
                    </a>
                    <a href="#"
                        class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-[var(--fe-emerald)] transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.2c-5.4 0-9.8 4.4-9.8 9.8 0 4.8 3.4 8.8 7.9 9.7v-6.9H7.7v-2.8h2.4V9.9c0-2.4 1.4-3.7 3.6-3.7 1 0 2.1.2 2.1.2v2.4h-1.2c-1.2 0-1.6.7-1.6 1.5v1.8h2.7l-.4 2.8h-2.3V21.7c4.5-.9 7.9-4.9 7.9-9.7 0-5.4-4.4-9.8-9.9-9.8z" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    {{-- ================= FLOATING AI ASSISTANT (UI PLACEHOLDER) =================
          --}}
<div x-data="chatbot()" class="fixed bottom-5 right-5 z-50">

    {{-- Launcher button --}}
    <button
        @click="open = !open"
        class="w-14 h-14 rounded-full bg-[var(--fe-emerald)] text-white shadow-xl shadow-emerald-900/20 flex items-center justify-center hover:bg-[var(--fe-emerald-dk)] transition">

        <svg
            x-show="!open"
            class="w-6 h-6"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.8">
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
        </svg>

        <svg
            x-show="open"
            x-cloak
            class="w-6 h-6"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.8">
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M6 18L18 6M6 6l12 12" />
        </svg>

    </button>


    {{-- Chat panel --}}
    <div
        x-show="open"
        x-cloak
        x-transition
        class="absolute bottom-16 right-0 w-80 sm:w-96 bg-white rounded-2xl border border-[var(--fe-line)] shadow-2xl overflow-hidden flex flex-col">

        {{-- Header --}}
        <div class="flex items-center gap-3 px-4 py-3.5 bg-[var(--fe-ink)] text-white">

            <div class="w-8 h-8 rounded-full bg-[var(--fe-emerald)] flex items-center justify-center shrink-0">

                <svg
                    class="w-4 h-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>

            </div>

            <div class="min-w-0">
                <p class="font-heading text-sm font-semibold leading-none">
                    FitElite Assistant
                </p>

                <p class="text-[11px] text-white/50 mt-1">
                    AI Assistant
                </p>
            </div>

        </div>


        {{-- Message area --}}
        <div
            class="flex-1 max-h-80 overflow-y-auto px-4 py-4 space-y-3 bg-[var(--fe-cloud)]">

            <template
                x-for="(message, i) in messages"
                :key="i">

                <div
                    :class="message.from === 'user'
                        ? 'flex justify-end'
                        : 'flex justify-start'">

                    <p
                        :class="message.from === 'user'
                            ? 'bg-[var(--fe-emerald)] text-white rounded-2xl rounded-br-sm'
                            : 'bg-white border border-[var(--fe-line)] text-[var(--fe-ink)] rounded-2xl rounded-bl-sm'"
                        class="max-w-[80%] px-3.5 py-2.5 text-sm leading-relaxed"
                        x-text="message.text">
                    </p>

                </div>

            </template>

        </div>


        {{-- Suggested questions --}}
        <div
            class="px-4 pt-3 flex flex-wrap gap-2 bg-white border-t border-[var(--fe-line)]">

            <button
                type="button"
                @click="draft = 'What should I buy for strength training?'; send()"
                class="px-3 py-1.5 rounded-full border border-[var(--fe-line)] text-xs font-heading hover:bg-[var(--fe-cloud)] transition">
                Strength training gear?
            </button>

            <button
                type="button"
                @click="draft = 'Where is my order?'; send()"
                class="px-3 py-1.5 rounded-full border border-[var(--fe-line)] text-xs font-heading hover:bg-[var(--fe-cloud)] transition">
                Where's my order?
            </button>

        </div>


        {{-- Input --}}
        <form
            @submit.prevent="send()"
            class="flex items-center gap-2 p-3 bg-white">

            <input
                type="text"
                x-model="draft"
                placeholder="Type a message…"
                class="flex-1 h-11 px-4 rounded-xl border border-[var(--fe-line)] outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] transition text-sm">

            <button
                type="submit"
                class="w-11 h-11 shrink-0 rounded-xl bg-[var(--fe-emerald)] text-white flex items-center justify-center hover:bg-[var(--fe-emerald-dk)] transition">

                <svg
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />

                </svg>

            </button>

        </form>

    </div>

</div>


<script>
    function chatbot() {
        return {
            open: false,

            messages: [
                {
                    from: 'bot',
                    text: "Hey! I'm the FitElite Assistant. Ask me about products, orders, or your fitness goals."
                }
            ],

            draft: '',

            async send() {

                if (!this.draft.trim()) {
                    return;
                }

                const message = this.draft.trim();

                this.messages.push({
                    from: 'user',
                    text: message
                });

                this.draft = '';

                this.messages.push({
                    from: 'bot',
                    text: 'Thinking...'
                });

                const loadingIndex = this.messages.length - 1;

                try {

                    const csrfToken = document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content');

                    const response = await fetch('/ai/chat', {
                        method: 'POST',

                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },

                        body: JSON.stringify({
                            message: message
                        })
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(
                            data.message || 'Something went wrong.'
                        );
                    }

                    this.messages[loadingIndex] = {
                        from: 'bot',
                        text: data.response
                    };

                } catch (error) {

                    console.error('AI Chat Error:', error);

                    this.messages[loadingIndex] = {
                        from: 'bot',
                        text: 'Sorry, I could not process your request right now.'
                    };
                }
            }
        };
    }
</script>

    @stack('scripts')
</body>

</html>
