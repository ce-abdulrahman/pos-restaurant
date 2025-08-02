<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Table;
use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        $today      = Carbon::today();
        $tomorrow   = $today->copy()->addDay();

        // Today's completed sales total
        $todaySales = Order::where('status', Order::STATUS_COMPLETED)
            ->whereBetween('updated_at', [$today, $tomorrow])
            ->sum('total');

        // Orders placed today
        $ordersToday = Order::whereBetween('created_at', [$today, $tomorrow])->count();

        // Open orders
        $openOrders = Order::where('status', Order::STATUS_OPEN)->count();

        // Payments recorded today
        $paymentsToday = Payment::whereBetween('created_at', [$today, $tomorrow])
            ->sum('amount');

        // Free tables
        $freeTables = Table::where('status', Table::STATUS_FREE)->count();

        // Totals for reference
        $totalCategories = Category::count();
        $totalProducts   = Product::count();
        $totalTables     = Table::count();

        return view('home', compact(
            'todaySales',
            'ordersToday',
            'openOrders',
            'paymentsToday',
            'freeTables',
            'totalCategories',
            'totalProducts',
            'totalTables'
        ));
    }
}
