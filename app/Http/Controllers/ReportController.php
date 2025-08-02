<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Category;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use DB;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:manager']);
    }

    /**
     * Display report with optional date range.
     */
    public function index(Request $request): View
    {
        // 1. Parse date range or default last 7 days
        $end   = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::today()->endOfDay();
        $start = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : $end->copy()->subDays(6)->startOfDay();

        // 1a. Build labels/dates array
        $period = [];
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $period[] = $date->format('Y-m-d');
        }

        // 1b. Sales per day
        $salesTotals = [];
        foreach ($period as $day) {
            $salesTotals[] = Order::where('status', Order::STATUS_COMPLETED)
                ->whereDate('created_at', $day)
                ->sum('total');
        }

        // 2. Top‐Selling Products (by qty)
        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->whereHas('order', fn($q) =>
                $q->where('status', Order::STATUS_COMPLETED)
                  ->whereBetween('created_at', [$start, $end])
            )
            ->groupBy('product_id')
            ->with('product')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // 3. Sales by Category (revenue)
        $salesByCategory = OrderItem::select('products.category_id', DB::raw('SUM(order_items.quantity * order_items.unit_price) as revenue'))
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereHas('order', fn($q) =>
                $q->where('status', Order::STATUS_COMPLETED)
                  ->whereBetween('created_at', [$start, $end])
            )
            ->groupBy('products.category_id')
            ->get()
            ->map(fn($row) => [
                'category' => Category::find($row->category_id)->name,
                'revenue'  => round($row->revenue, 2),
            ]);

        return view('reports.index', compact(
            'period', 'salesTotals',
            'topProducts', 'salesByCategory',
            'start', 'end'
        ));
    }

    /**
     * Export filtered report to PDF.
     */
    public function exportPdf(Request $request)
    {
        // Reuse the same data logic
        $view = $this->index($request)->render();

        $pdf = Pdf::loadHTML($view)
            ->setPaper('a4', 'landscape');

        $filename = 'report_'.$request->input('start_date',$request->input('end_date', now()->toDateString())).'.pdf';

        return $pdf->download($filename);
    }
}
