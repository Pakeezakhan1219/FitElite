@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Welcome back — here’s what’s happening at FitElite today.')

@section('page-actions')
    <a href="{{ route('admin.products.create') }}"
        class="flex items-center gap-2 px-4 h-11 rounded-xl bg-[var(--fe-emerald)] text-white font-heading text-sm hover:bg-[var(--fe-emerald-dk)] transition">
        <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        Add Product
    </a>
@endsection

@section('content')

    {{-- ================= STAT CARDS ================= --}}
    {{-- Replace the hardcoded figures below with values passed from AdminDashboardController --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

        {{-- Total Revenue --}}
        <div class="relative bg-white rounded-2xl border border-[var(--fe-line)] p-6 overflow-hidden shadow-sm">
            <div class="fe-speedcut absolute -top-10 -right-10 w-28 h-28 opacity-10"></div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 rounded-xl bg-[var(--fe-emerald-100)] flex items-center justify-center">
                    <svg class="w-5.5 h-5.5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8c-1.7 0-3 .9-3 2s1.3 2 3 2 3 .9 3 2-1.3 2-3 2m0-8c1.1 0 2.1.4 2.6 1.1M12 8V6m0 10v2m9-6a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span
                    class="flex items-center gap-1 text-xs font-heading font-semibold text-[var(--fe-emerald-dk)] bg-[var(--fe-emerald-100)] px-2 py-1 rounded-full">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                    </svg>
                    12.4%
                </span>
            </div>
            <p class="font-display text-4xl leading-none">Rs. {{ number_format(485200) }}</p>
            <p class="text-sm text-[var(--fe-ink)]/50 mt-2 font-heading">Total Revenue</p>
        </div>

        {{-- Total Orders --}}
        <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 rounded-xl bg-[var(--fe-blue-100)] flex items-center justify-center">
                    <svg class="w-5.5 h-5.5 text-[var(--fe-blue)]" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 2a1 1 0 00-1 1v1H6a2 2 0 00-2 2v13a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2V3a1 1 0 00-1-1H9zM7 8h10M7 12h10M7 16h6" />
                    </svg>
                </div>
                <span
                    class="flex items-center gap-1 text-xs font-heading font-semibold text-[var(--fe-emerald-dk)] bg-[var(--fe-emerald-100)] px-2 py-1 rounded-full">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                    </svg>
                    8.1%
                </span>
            </div>
            <p class="font-display text-4xl leading-none">{{ number_format(1248) }}</p>
            <p class="text-sm text-[var(--fe-ink)]/50 mt-2 font-heading">Total Orders</p>
        </div>

        {{-- Total Products --}}
        <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center">
                    <svg class="w-5.5 h-5.5 text-[var(--fe-amber)]" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <span
                    class="text-xs font-heading font-semibold text-[var(--fe-ink)]/40 bg-[var(--fe-cloud)] px-2 py-1 rounded-full">Live</span>
            </div>
            <p class="font-display text-4xl leading-none">{{ number_format(342) }}</p>
            <p class="text-sm text-[var(--fe-ink)]/50 mt-2 font-heading">Active Products</p>
        </div>

        {{-- Total Customers --}}
        <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 rounded-xl bg-[var(--fe-cloud)] flex items-center justify-center">
                    <svg class="w-5.5 h-5.5 text-[var(--fe-ink)]/70" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-4.13a4 4 0 10-4-4 4 4 0 004 4zm6 0a4 4 0 10-4-4" />
                    </svg>
                </div>
                <span
                    class="flex items-center gap-1 text-xs font-heading font-semibold text-[var(--fe-emerald-dk)] bg-[var(--fe-emerald-100)] px-2 py-1 rounded-full">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                    </svg>
                    4.6%
                </span>
            </div>
            <p class="font-display text-4xl leading-none">{{ number_format(2931) }}</p>
            <p class="text-sm text-[var(--fe-ink)]/50 mt-2 font-heading">Registered Customers</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- ================= RECENT ORDERS TABLE ================= --}}
        <div class="xl:col-span-2 bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-6 py-5 border-b border-[var(--fe-line)]">
                <h2 class="font-heading font-semibold">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}"
                    class="text-sm font-heading text-[var(--fe-emerald-dk)] hover:underline">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr
                            class="text-left text-[var(--fe-ink)]/40 font-heading text-xs uppercase tracking-wide border-b border-[var(--fe-line)]">
                            <th class="px-6 py-3 font-medium">Order</th>
                            <th class="px-6 py-3 font-medium">Customer</th>
                            <th class="px-6 py-3 font-medium">Status</th>
                            <th class="px-6 py-3 font-medium text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--fe-line)]">
                        {{-- @forelse($recentOrders as $order) --}}
                        <tr class="hover:bg-[var(--fe-cloud)] transition">
                            <td class="px-6 py-4 font-heading font-medium">#FE-10248</td>
                            <td class="px-6 py-4 text-[var(--fe-ink)]/70">Ahmed Raza</td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-heading font-medium bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-emerald)]"></span> Delivered
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-heading font-semibold">Rs. 8,499</td>
                        </tr>
                        <tr class="hover:bg-[var(--fe-cloud)] transition">
                            <td class="px-6 py-4 font-heading font-medium">#FE-10247</td>
                            <td class="px-6 py-4 text-[var(--fe-ink)]/70">Sana Malik</td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-heading font-medium bg-[var(--fe-blue-100)] text-[var(--fe-blue)]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-blue)]"></span> Processing
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-heading font-semibold">Rs. 3,250</td>
                        </tr>
                        <tr class="hover:bg-[var(--fe-cloud)] transition">
                            <td class="px-6 py-4 font-heading font-medium">#FE-10246</td>
                            <td class="px-6 py-4 text-[var(--fe-ink)]/70">Bilal Khan</td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-heading font-medium bg-amber-50 text-[var(--fe-amber)]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-amber)]"></span> Pending
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-heading font-semibold">Rs. 12,000</td>
                        </tr>
                        <tr class="hover:bg-[var(--fe-cloud)] transition">
                            <td class="px-6 py-4 font-heading font-medium">#FE-10245</td>
                            <td class="px-6 py-4 text-[var(--fe-ink)]/70">Hina Aslam</td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-heading font-medium bg-red-50 text-[var(--fe-red)]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--fe-red)]"></span> Cancelled
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-heading font-semibold">Rs. 5,600</td>
                        </tr>
                        {{-- @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center text-[var(--fe-ink)]/40">No orders yet.</td></tr>
                        @endforelse --}}
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ================= SIDE PANEL ================= --}}
        <div class="space-y-6">

            {{-- Quick actions --}}
            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6">
                <h2 class="font-heading font-semibold mb-4">Quick Actions</h2>
                <div class="space-y-2">
                    <a href="{{ route('admin.products.create') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[var(--fe-cloud)] hover:bg-[var(--fe-emerald-100)] transition font-heading text-sm">
                        <svg class="w-5 h-5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Add New Product
                    </a>
                    <a href="{{ route('admin.categories.create') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[var(--fe-cloud)] hover:bg-[var(--fe-emerald-100)] transition font-heading text-sm">
                        <svg class="w-5 h-5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                        Add New Category
                    </a>
                    <a href="{{ route('admin.orders.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[var(--fe-cloud)] hover:bg-[var(--fe-emerald-100)] transition font-heading text-sm">
                        <svg class="w-5 h-5 text-[var(--fe-emerald-dk)]" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Manage Orders
                    </a>
                </div>
            </div>

            {{-- Low stock alert --}}
            <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-heading font-semibold">Low Stock</h2>
                    <span
                        class="text-xs font-heading font-semibold text-[var(--fe-red)] bg-red-50 px-2 py-1 rounded-full">3
                        items</span>
                </div>
                <div class="space-y-4">
                    {{-- @forelse($lowStockProducts as $product) --}}
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/products/placeholder.jpg') }}"
                            class="w-11 h-11 rounded-lg object-cover bg-[var(--fe-cloud)]" alt="Product">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-heading font-medium truncate">Pro Resistance Band Set</p>
                            <p class="text-xs text-[var(--fe-red)]">Only 4 left in stock</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/products/placeholder.jpg') }}"
                            class="w-11 h-11 rounded-lg object-cover bg-[var(--fe-cloud)]" alt="Product">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-heading font-medium truncate">Adjustable Dumbbell 20kg</p>
                            <p class="text-xs text-[var(--fe-red)]">Only 2 left in stock</p>
                        </div>
                    </div>
                    {{-- @endforelse --}}
                </div>
            </div>
        </div>
    </div>
@endsection
