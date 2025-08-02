<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KitchenController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:manager|cashier');
    }

    public function index(): View
    {
        // Load all open orders
        $orders = Order::with('items.product')->where('status', Order::STATUS_OPEN)->get();
        return view('kitchen.index', compact('orders'));
    }

    public function complete(Order $order): RedirectResponse
    {
        // Mark as “in–progress” or “served”
        $order->update(['status' => Order::STATUS_COMPLETED]);
        return back();
    }
}
