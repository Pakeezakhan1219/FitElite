<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DemandForecastService;

class DemandForecastController extends Controller
{
    protected DemandForecastService $forecastService;

    public function __construct(DemandForecastService $forecastService)
    {
        $this->forecastService = $forecastService;
    }

    public function index()
    {
        // Retrieve actual monthly sales history.
        $products = $this->forecastService->getSalesHistory();

        // Calculate dashboard statistics.
        $totalProducts = $products->count();

        $eligibleProducts = $products->where(
            'forecast_eligible',
            true
        )->count();

        $insufficientProducts = $products->where(
            'forecast_status',
            'insufficient_history'
        )->count();

        $productsWithSales = $products->filter(function ($product) {
            return collect($product['monthly_sales'])
                ->sum('units_sold') > 0;
        })->count();

        $totalUnitsSold = $products->sum(function ($product) {
            return collect($product['monthly_sales'])
                ->sum('units_sold');
        });

        $summary = [
            'total_products' => $totalProducts,
            'eligible_products' => $eligibleProducts,
            'insufficient_products' => $insufficientProducts,
            'products_with_sales' => $productsWithSales,
            'total_units_sold' => $totalUnitsSold,
        ];

        return view('admin.demand-forecasts.index', compact(
            'products',
            'summary'
        ));
    }
}
