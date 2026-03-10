<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();

        $totalSales = Order::sum('total_amount');

        $today = Order::whereDate('created_at', today())
                    ->sum('total_amount');

        return view('dashboard', compact(
            'totalOrders',
            'totalSales',
            'today'
        ));
    }
}
