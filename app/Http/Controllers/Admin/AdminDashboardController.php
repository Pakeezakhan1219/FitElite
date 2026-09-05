<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // RECENT ORDERS
        $recentOrders = Order::with('user')
            ->latest()
            ->take(10)
            ->get();


        // LOW STOCK PRODUCTS
        $lowStockProducts = Product::where('stock', '<=', 3)->get();

        // This Month vs Last Month
        $thisMonthStart = Carbon::now()->startOfMonth();
        $thisMonthEnd = Carbon::now()->endOfMonth();

        $lastMonthStart = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();


        // This month's sales
        $thisMonthRevenue = Order::whereBetween('created_at', [
            $thisMonthStart,
            $thisMonthEnd
        ])->sum('total_amount');

        $thisMonthOrders = Order::whereBetween('created_at', [
            $thisMonthStart,
            $thisMonthEnd
        ])->count();

        // Last month's sales
        $lastMonthRevenue = Order::whereBetween('created_at', [
            $lastMonthStart,
            $lastMonthEnd
        ])->sum('total_amount');

        $lastMonthOrders = Order::whereBetween('created_at', [
            $lastMonthStart,
            $lastMonthEnd
        ])->count();

        // Average Order Value
        $thisMonthAverageOrder = $thisMonthOrders > 0
            ? $thisMonthRevenue / $thisMonthOrders
            : 0;

        $lastMonthAverageOrder = $lastMonthOrders > 0
            ? $lastMonthRevenue / $lastMonthOrders
            : 0;

        // Revenue percentage change
        $revenueChange = $lastMonthRevenue > 0
            ? (($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100
            : 0;


        // Order percentage change
        $orderChange = $lastMonthOrders > 0
            ? (($thisMonthOrders - $lastMonthOrders) / $lastMonthOrders) * 100
            : 0;


        // FR-5: NEW CUSTOMERS

        $thisMonthCustomers = User::whereBetween('created_at', [
            $thisMonthStart,
            $thisMonthEnd
        ])->count();

        $lastMonthCustomers = User::whereBetween('created_at', [
            $lastMonthStart,
            $lastMonthEnd
        ])->count();


        // Customer growth percentage
        $customerGrowth = $lastMonthCustomers > 0
            ? (($thisMonthCustomers - $lastMonthCustomers) / $lastMonthCustomers) * 100
            : 0;

        // ================= SALES COMPARISON CHART =================

        // This Month - daily sales
        $thisMonthDailySales = Order::whereBetween('created_at', [
            $thisMonthStart,
            $thisMonthEnd
        ])
            ->selectRaw('DATE(created_at) as date')
            ->selectRaw('SUM(total_amount) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // Last Month - daily sales
        $lastMonthDailySales = Order::whereBetween('created_at', [
            $lastMonthStart,
            $lastMonthEnd
        ])
            ->selectRaw('DATE(created_at) as date')
            ->selectRaw('SUM(total_amount) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $thisMonthChartLabels = [];
        $thisMonthChartRevenue = [];

        $lastMonthChartLabels = [];
        $lastMonthChartRevenue = [];

        // This month
        $daysThisMonth = Carbon::now()->daysInMonth;

        for ($day = 1; $day <= $daysThisMonth; $day++) {

            $date = Carbon::now()->startOfMonth()->addDays($day - 1);
            $dateKey = $date->format('Y-m-d');

            $thisMonthChartLabels[] = $date->format('d');

            $thisMonthChartRevenue[] = (float) (
                $thisMonthDailySales[$dateKey]->revenue ?? 0
            );
        }

        // Last month
        $daysLastMonth = Carbon::now()->subMonth()->daysInMonth;

        for ($day = 1; $day <= $daysLastMonth; $day++) {

            $date = Carbon::now()->subMonth()->startOfMonth()->addDays($day - 1);
            $dateKey = $date->format('Y-m-d');

            $lastMonthChartLabels[] = $date->format('d');

            $lastMonthChartRevenue[] = (float) (
                $lastMonthDailySales[$dateKey]->revenue ?? 0
            );
        }

        return view('admin.dashboard', compact(
            'recentOrders',
            'lowStockProducts',

            // FR-4
            'thisMonthRevenue',
            'lastMonthRevenue',
            'thisMonthOrders',
            'lastMonthOrders',
            'thisMonthAverageOrder',
            'lastMonthAverageOrder',
            'revenueChange',
            'orderChange',

            //chart
            'thisMonthChartLabels',
            'thisMonthChartRevenue',
            'lastMonthChartLabels',
            'lastMonthChartRevenue',
            
            // FR-5
            'thisMonthCustomers',
            'lastMonthCustomers',
            'customerGrowth'
        ));
    }
}
