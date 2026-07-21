<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;




class CustomerDashboardController extends Controller
{
    public function index()
    {

        $recentOrders = Order::where('user_id', Auth::id())
            ->latest()
            ->take(5)
            ->get();

        $orderCount = Order::where('user_id', Auth::id())->count();

        $totalSpent = Order::where('user_id', Auth::id())
            ->where('status', 'Delivered')
            ->sum('total_amount');

        return view('customers.dashboard', compact(
            'recentOrders',
            'orderCount',
            'totalSpent'
        ));
    }
}
