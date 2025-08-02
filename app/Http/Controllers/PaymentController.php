<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use DB;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:cashier');
    }

    /**
     * Show all payments.
     */
    public function index(): View
    {
        $payments = Payment::with('order.table')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('payments.index', compact('payments'));
    }

    /**
     * Show form to record a payment.
     */
    public function create(): View
    {
        // Only open orders
        $orders = Order::with('table')
            ->where('status', Order::STATUS_OPEN)
            ->get();

        return view('payments.create', compact('orders'));
    }

    /**
     * Store a new payment.
     */
    public function store(StorePaymentRequest $request): RedirectResponse
    {
        return DB::transaction(function() use ($request) {
            $data  = $request->validated();
            $order = Order::findOrFail($data['order_id']);

            // Ensure amount covers total
            if (bccomp($data['amount'], $order->total, 2) < 0) {
                return back()
                    ->withInput()
                    ->withErrors(['amount' => 'Amount must be at least order total ($' . number_format($order->total,2) . ').']);
            }

            // Save payment
            Payment::create($data);

            // Mark order completed & free table
            $order->update(['status' => Order::STATUS_COMPLETED]);
            $order->table->update(['status' => \App\Models\Table::STATUS_FREE]);

            return redirect()
                ->route('payments.index')
                ->with('success', 'Payment recorded and order completed.');
        });
    }

    /**
     * (Optional) Show a single payment.
     */
    public function show(Payment $payment): View
    {
        $payment->load('order.table');
        return view('payments.show', compact('payment'));
    }
}
