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
    {{-- ================= FR-4 + FR-5 STAT CARDS ================= --}}

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

        {{-- ================= FR-4: REVENUE ================= --}}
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
                    class="text-xs font-heading font-semibold
                {{ $revenueChange >= 0 ? 'text-[var(--fe-emerald-dk)] bg-[var(--fe-emerald-100)]' : 'text-red-600 bg-red-50' }}
                px-2 py-1 rounded-full">

                    {{ $revenueChange >= 0 ? '+' : '' }}
                    {{ number_format($revenueChange, 1) }}%

                </span>

            </div>

            <p class="font-display text-3xl leading-none">
                Rs. {{ number_format($thisMonthRevenue, 0) }}
            </p>

            <p class="text-sm text-[var(--fe-ink)]/50 mt-2 font-heading">
                Revenue This Month
            </p>

            <p class="text-xs text-[var(--fe-ink)]/40 mt-1">
                Last month:
                Rs. {{ number_format($lastMonthRevenue, 0) }}
            </p>

        </div>


        {{-- ================= FR-4: ORDERS ================= --}}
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
                    class="text-xs font-heading font-semibold
                {{ $orderChange >= 0 ? 'text-[var(--fe-emerald-dk)] bg-[var(--fe-emerald-100)]' : 'text-red-600 bg-red-50' }}
                px-2 py-1 rounded-full">

                    {{ $orderChange >= 0 ? '+' : '' }}
                    {{ number_format($orderChange, 1) }}%

                </span>

            </div>

            <p class="font-display text-4xl leading-none">
                {{ number_format($thisMonthOrders) }}
            </p>

            <p class="text-sm text-[var(--fe-ink)]/50 mt-2 font-heading">
                Orders This Month
            </p>

            <p class="text-xs text-[var(--fe-ink)]/40 mt-1">
                Last month: {{ number_format($lastMonthOrders) }}
            </p>

        </div>


        {{-- ================= FR-4: AVERAGE ORDER VALUE ================= --}}
        <div class="bg-white rounded-2xl border border-[var(--fe-line)] p-6 shadow-sm">

            <div class="flex items-center justify-between mb-4">

                <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center">

                    <svg class="w-5.5 h-5.5 text-[var(--fe-amber)]" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v12m6-9H9.5a2.5 2.5 0 000 5H15a2.5 2.5 0 010 5H6" />

                    </svg>

                </div>

                <span
                    class="text-xs font-heading font-semibold text-[var(--fe-ink)]/40
                bg-[var(--fe-cloud)] px-2 py-1 rounded-full">
                </span>

            </div>

            <p class="font-display text-3xl leading-none">
                Rs. {{ number_format($thisMonthAverageOrder, 0) }}
            </p>

            <p class="text-sm text-[var(--fe-ink)]/50 mt-2 font-heading">
                Average Order Value
            </p>

            <p class="text-xs text-[var(--fe-ink)]/40 mt-1">
                Last month:
                Rs. {{ number_format($lastMonthAverageOrder, 0) }}
            </p>

        </div>


        {{-- ================= FR-5: NEW CUSTOMERS ================= --}}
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
                    class="text-xs font-heading font-semibold
                {{ $customerGrowth >= 0 ? 'text-[var(--fe-emerald-dk)] bg-[var(--fe-emerald-100)]' : 'text-red-600 bg-red-50' }}
                px-2 py-1 rounded-full">

                    {{ $customerGrowth >= 0 ? '+' : '' }}
                    {{ number_format($customerGrowth, 1) }}%

                </span>

            </div>

            <p class="font-display text-4xl leading-none">
                {{ number_format($thisMonthCustomers) }}
            </p>

            <p class="text-sm text-[var(--fe-ink)]/50 mt-2 font-heading">
                New Customers
            </p>

            <p class="text-xs text-[var(--fe-ink)]/40 mt-1">
                Last month: {{ number_format($lastMonthCustomers) }}
            </p>

        </div>

    </div>

    {{-- ================= FR-4: SALES ANALYTICS CHART ================= --}}

   {{-- ================= FR-4: SALES COMPARISON ================= --}}

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

    {{-- THIS MONTH --}}
    <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6">

        <div class="mb-5">
            <h2 class="font-heading text-lg font-semibold">
                This Month's Sales
            </h2>

            <p class="text-sm text-[var(--fe-ink)]/50 mt-1">
                Daily revenue for {{ now()->format('F Y') }}
            </p>
        </div>

        <div class="relative h-64">
            <canvas id="thisMonthSalesChart"></canvas>
        </div>

    </div>


    {{-- LAST MONTH --}}
    <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm p-6">

        <div class="mb-5">
            <h2 class="font-heading text-lg font-semibold">
                Last Month's Sales
            </h2>

            <p class="text-sm text-[var(--fe-ink)]/50 mt-1">
                Daily revenue for {{ now()->subMonth()->format('F Y') }}
            </p>
        </div>

        <div class="relative h-64">
            <canvas id="lastMonthSalesChart"></canvas>
        </div>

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
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-[var(--fe-cloud)] transition">
                                <td class="px-6 py-4 font-heading font-medium">
                                    #FE-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-6 py-4 text-[var(--fe-ink)]/70">{{ $order->user->name }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-heading font-medium bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)]">
                                        <span
                                            class="w-1.5 h-1.5 rounded-full bg-[var(--fe-emerald)]"></span>{{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-heading font-semibold">{{ $order->total_amount }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-[var(--fe-ink)]/40">No orders yet.
                                </td>
                            </tr>
                        @endforelse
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
                    <div class="space-y-4">
                        @forelse($lowStockProducts as $product)
                            <div class="flex items-center gap-3">

                                <img src="{{ asset('storage/' . $product->image) }}"
                                    class="w-11 h-11 rounded-lg object-cover bg-[var(--fe-cloud)]" alt="Product">

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-heading font-medium truncate">
                                        {{ $product->name }}
                                    </p>

                                    <p class="text-xs text-[var(--fe-red)]">
                                        Only {{ $product->stock }} left in stock
                                    </p>
                                </div>

                            </div>
                        @empty
                            <p class="text-sm text-[var(--fe-ink)]/60">
                                No low-stock products.
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection

//chart
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // ================= THIS MONTH =================

        const thisMonthCanvas =
            document.getElementById('thisMonthSalesChart');

        if (thisMonthCanvas) {

            new Chart(thisMonthCanvas, {

                type: 'line',

                data: {
                    labels: @json($thisMonthChartLabels),

                    datasets: [{
                        label: 'Sales',

                        data: @json($thisMonthChartRevenue),

                        borderColor: '#0FA968',

                        backgroundColor: 'rgba(15, 169, 104, 0.08)',

                        borderWidth: 3,

                        tension: 0.35,

                        fill: true,

                        pointRadius: 2,

                        pointHoverRadius: 5
                    }]
                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {

                            callbacks: {

                                label: function(context) {

                                    return ' Sales: Rs. ' +
                                        Number(context.raw)
                                        .toLocaleString();

                                }

                            }

                        }

                    },

                    scales: {

                        y: {

                            beginAtZero: true,

                            grid: {
                                color: '#E7E9E6'
                            },

                            ticks: {

                                callback: function(value) {

                                    return 'Rs. ' +
                                        Number(value)
                                        .toLocaleString();

                                }

                            }

                        },

                        x: {

                            grid: {
                                display: false
                            },

                            title: {
                                display: true,
                                text: 'Day'
                            }

                        }

                    }

                }

            });

        }


        // ================= LAST MONTH =================

        const lastMonthCanvas =
            document.getElementById('lastMonthSalesChart');

        if (lastMonthCanvas) {

            new Chart(lastMonthCanvas, {

                type: 'line',

                data: {

                    labels: @json($lastMonthChartLabels),

                    datasets: [{
                        label: 'Sales',

                        data: @json($lastMonthChartRevenue),

                        borderColor: '#2F6FED',

                        backgroundColor: 'rgba(47, 111, 237, 0.08)',

                        borderWidth: 3,

                        tension: 0.35,

                        fill: true,

                        pointRadius: 2,

                        pointHoverRadius: 5
                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {
                            display: false
                        },

                        tooltip: {

                            callbacks: {

                                label: function(context) {

                                    return ' Sales: Rs. ' +
                                        Number(context.raw)
                                        .toLocaleString();

                                }

                            }

                        }

                    },

                    scales: {

                        y: {

                            beginAtZero: true,

                            grid: {
                                color: '#E7E9E6'
                            },

                            ticks: {

                                callback: function(value) {

                                    return 'Rs. ' +
                                        Number(value)
                                        .toLocaleString();

                                }

                            }

                        },

                        x: {

                            grid: {
                                display: false
                            },

                            title: {
                                display: true,
                                text: 'Day'
                            }

                        }

                    }

                }

            });

        }

    });
</script>
@endpush
