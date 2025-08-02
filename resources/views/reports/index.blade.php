@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Reports</h1>

    {{-- Date Range Filter --}}
    <form method="GET" action="{{ route('reports.index') }}" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" name="start_date" id="start_date"
                   class="form-control" value="{{ $start->format('Y-m-d') }}">
        </div>
        <div class="col-md-3">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" name="end_date" id="end_date"
                   class="form-control" value="{{ $end->format('Y-m-d') }}">
        </div>
        <div class="col-md-3 align-self-end">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('reports.pdf', request()->query()) }}"
               class="btn btn-secondary">Export PDF</a>
        </div>
    </form>

    {{-- 1. Sales Over Time --}}
    <div class="my-4">
        <h3>Sales ({{ $start->format('M j, Y') }} – {{ $end->format('M j, Y') }})</h3>
        <canvas id="salesChart" height="100"></canvas>
    </div>

    {{-- 2. Top-Selling Products --}}
    <div class="my-4">
        <h3>Top-Selling Products</h3>
        @if($topProducts->isNotEmpty())
        <table class="table table-bordered">
            <thead><tr><th>Product</th><th>Qty Sold</th></tr></thead>
            <tbody>
                @foreach($topProducts as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->total_qty }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <p>No sales in this period.</p>
        @endif
    </div>

    {{-- 3. Sales by Category --}}
    <div class="my-4 row">
        <div class="col-md-6">
            <h3>Sales by Category (Table)</h3>
            @if($salesByCategory->isNotEmpty())
            <table class="table table-striped">
                <thead><tr><th>Category</th><th>Revenue</th></tr></thead>
                <tbody>
                    @foreach($salesByCategory as $row)
                    <tr>
                        <td>{{ $row['category'] }}</td>
                        <td>${{ number_format($row['revenue'],2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p>No category sales in this period.</p>
            @endif
        </div>
        <div class="col-md-6">
            <h3>Sales by Category (Pie Chart)</h3>
            <canvas id="categoryChart" height="200"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sales line chart
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: @json($period),
            datasets: [{
                label: 'Daily Sales',
                data: @json($salesTotals),
                borderColor: '#007bff',
                backgroundColor: 'rgba(0,123,255,0.1)',
                fill: true, tension: 0.3
            }]
        },
        options: { scales: { y: { beginAtZero: true } } }
    });

    // Category pie chart
    const catData = @json($salesByCategory->pluck('revenue'));
    const catLabels = @json($salesByCategory->pluck('category'));
    new Chart(document.getElementById('categoryChart'), {
        type: 'pie',
        data: {
            labels: catLabels,
            datasets: [{
                data: catData,
                backgroundColor: [
                    '#007bff','#28a745','#ffc107','#dc3545','#17a2b8'
                ]
            }]
        }
    });
});
</script>
@endpush
