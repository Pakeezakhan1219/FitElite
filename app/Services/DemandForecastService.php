<?php

namespace App\Services;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DemandForecastService
{
    /**
     * Minimum completed months of sales history
     * required before considering a product for forecasting.
     */
    private const MINIMUM_HISTORY_MONTHS = 12;

    /**
     * Get monthly sales history for all products.
     *
     * Only Paid and Delivered orders are counted.
     * Months without sales are recorded as zero,
     * starting from the product creation month.
     */
    public function getSalesHistory(): Collection
    {
        // Exclude the current incomplete month.
        $lastCompletedMonth = now()
            ->startOfMonth()
            ->subMonth();

        $currentMonthStart = now()->startOfMonth();

        // Retrieve actual monthly sales from the database.
        $sales = DB::table('order_items')
            ->join(
                'orders',
                'order_items.order_id',
                '=',
                'orders.id'
            )
            ->select(
                'order_items.product_id',
                DB::raw(
                    "DATE_FORMAT(orders.created_at, '%Y-%m-01') as month"
                ),
                DB::raw(
                    'SUM(order_items.quantity) as units_sold'
                )
            )
            ->where('orders.payment_status', 'Paid')
            ->where('orders.status', 'Delivered')
            ->where('orders.created_at', '<', $currentMonthStart)
            ->groupBy(
                'order_items.product_id',
                DB::raw(
                    "DATE_FORMAT(orders.created_at, '%Y-%m-01')"
                )
            )
            ->orderBy('month')
            ->get();

        $salesByProduct = $sales->groupBy('product_id');

        // Retrieve products and their current stock.
        $products = Product::query()
            ->select('id', 'name', 'stock', 'created_at')
            ->orderBy('id')
            ->get();

        return $products->map(function ($product) use (
            $salesByProduct,
            $lastCompletedMonth
        ) {

            $productSales = $salesByProduct
                ->get($product->id, collect())
                ->keyBy('month');

            $monthlySales = [];

            $startMonth = Carbon::parse($product->created_at)
                ->startOfMonth();

            // Build a continuous monthly sales timeline.
            for (
                $month = $startMonth->copy();
                $month->lte($lastCompletedMonth);
                $month->addMonth()
            ) {
                $monthKey = $month->format('Y-m-01');

                $sale = $productSales->get($monthKey);

                $monthlySales[] = [
                    'month' => $monthKey,
                    'units_sold' => (int) ($sale->units_sold ?? 0),
                ];
            }

            $historyMonths = count($monthlySales);

            $eligibleForForecast = (
                $historyMonths >= self::MINIMUM_HISTORY_MONTHS
            );

            return [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'current_stock' => (int) $product->stock,
                'monthly_sales' => $monthlySales,
                'history_months' => $historyMonths,
                'forecast_eligible' => $eligibleForForecast,
                'forecast_status' => $eligibleForForecast
                    ? 'ready_for_evaluation'
                    : 'insufficient_history',
            ];
        });
    }
}
