<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\RecommendationService;
use Illuminate\Support\Facades\Log;




class CustomerDashboardController extends Controller
{
    public function index(RecommendationService $recommendationService)
    {

        $recentOrders = Order::where('user_id', Auth::id())
            ->latest()
            ->take(5)
            ->get();

        $orderCount = Order::where('user_id', Auth::id())->count();

        $totalSpent = Order::where('user_id', Auth::id())
            ->where('status', 'Delivered')
            ->sum('total_amount');

        $recommendedProducts = $recommendationService->getRecommendations(
            Auth::id(),
            6
        );

        Log::info('Dashboard recommendation diagnostic', [
    'user_id' => Auth::id(),
    'count' => $recommendedProducts->count(),
    'product_ids' => $recommendedProducts->pluck('id')->all(),
]);

        return view('customers.dashboard', compact(
            'recentOrders',
            'orderCount',
            'totalSpent',
            'recommendedProducts',
        ));
    }
}
