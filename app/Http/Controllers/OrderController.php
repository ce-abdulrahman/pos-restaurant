<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Table;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use DB;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:waiter|cashier');
    }

    public function index(): View
    {
        $orders = Order::with('table')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        $tables   = Table::where('status', Table::STATUS_FREE)->get();
        $products = Product::where('is_available', true)->get();

        return view('orders.create', compact('tables', 'products'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        return DB::transaction(function() use ($request) {
            $data = $request->validated();

            // Create order
            $order = Order::create([
                'table_id' => $data['table_id'],
                'status'   => Order::STATUS_OPEN,
            ]);

            $subtotal = 0;
            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $lineTotal = $product->price * $item['quantity'];
                $subtotal += $lineTotal;

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'quantity'   => $item['quantity'],
                    'unit_price' => $product->price,
                    'note'       => $item['note'] ?? null,
                ]);
            }

            // Simple tax (e.g. 10%)
            $tax = round($subtotal * 0.10, 2);
            $order->update([
                'subtotal' => $subtotal,
                'tax'      => $tax,
                'total'    => $subtotal + $tax,
            ]);

            // Mark table occupied
            $order->table->update(['status' => Table::STATUS_OCCUPIED]);

            return redirect()
                ->route('orders.index')
                ->with('success', 'Order created successfully.');
        });
    }

    public function show(Order $order): View
    {
        $order->load(['table', 'items.product']);
        return view('orders.show', compact('order'));
    }

    public function destroy(Order $order): RedirectResponse
    {
        // Cancel order & free table
        $order->update(['status' => Order::STATUS_CANCELLED]);
        $order->table->update(['status' => Table::STATUS_FREE]);

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order cancelled.');
    }
}
