
@extends('layouts.admin')

@section('title', 'Demand Forecasting')
@section('page-title', 'Demand Forecasting')
@section('page-subtitle', 'Analyze product sales history and prepare smarter inventory decisions.')

@section('content')

<div class="space-y-6">

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Products</p>
            <h3 class="text-3xl font-bold mt-2 text-gray-900">
                {{ $summary['total_products'] }}
            </h3>
            <p class="text-xs text-gray-400 mt-2">Products in your catalog</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <p class="text-sm text-gray-500">Ready for Forecasting</p>
            <h3 class="text-3xl font-bold mt-2 text-emerald-600">
                {{ $summary['eligible_products'] }}
            </h3>
            <p class="text-xs text-gray-400 mt-2">At least 12 months of history</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <p class="text-sm text-gray-500">Insufficient History</p>
            <h3 class="text-3xl font-bold mt-2 text-amber-600">
                {{ $summary['insufficient_products'] }}
            </h3>
            <p class="text-xs text-gray-400 mt-2">Need more historical sales data</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Units Sold</p>
            <h3 class="text-3xl font-bold mt-2 text-gray-900">
                {{ number_format($summary['total_units_sold']) }}
            </h3>
            <p class="text-xs text-gray-400 mt-2">Paid and delivered orders</p>
        </div>

    </div>

    {{-- Information Notice --}}
    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
        <div class="flex items-start gap-3">
            <div class="text-amber-600 text-xl">ⓘ</div>

            <div>
                <h3 class="font-semibold text-amber-900">
                    More sales history is needed
                </h3>

                <p class="text-sm text-amber-800 mt-1 leading-relaxed">
                    Demand forecasting requires at least 12 months of
                    historical sales data for each product. Products with
                    insufficient history will not receive actual demand
                    predictions. This prevents unreliable forecasts.
                </p>
            </div>
        </div>
    </div>

    {{-- Product Sales History Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">
                Product Sales History
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Monthly sales from paid and delivered orders.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">Product</th>
                        <th class="px-5 py-4">Current Stock</th>
                        <th class="px-5 py-4">History (Months)</th>
                        <th class="px-5 py-4">Total Units Sold</th>
                        <th class="px-5 py-4">Forecast Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($products as $product)

                        @php
                            $totalSold = collect($product['monthly_sales'])
                                ->sum('units_sold');
                        @endphp

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-5 py-4">
                                <div class="font-semibold text-gray-900">
                                    {{ $product['product_name'] }}
                                </div>

                                <div class="text-xs text-gray-400 mt-1">
                                    Product #{{ $product['product_id'] }}
                                </div>
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-700">
                                {{ $product['current_stock'] }} units
                            </td>

                            <td class="px-5 py-4 text-gray-700">
                                {{ $product['history_months'] }} / 12
                            </td>

                            <td class="px-5 py-4 font-semibold text-gray-900">
                                {{ $totalSold }} units
                            </td>

                            <td class="px-5 py-4">

                                @if($product['forecast_eligible'])

                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                        Ready for evaluation
                                    </span>

                                @else

                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                        Insufficient history
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-gray-500">
                                No products found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
