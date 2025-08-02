@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
  <h1 class="mb-4">Dashboard</h1>

  <div class="row g-4">
    {{-- Sales Today --}}
    <div class="col-lg-3 col-sm-6">
      <div class="card text-white bg-primary h-100">
        <div class="card-body">
          <h5 class="card-title">Sales Today</h5>
          <p class="card-text fs-2">${{ number_format($todaySales, 2) }}</p>
        </div>
      </div>
    </div>

    {{-- Orders Placed --}}
    <div class="col-lg-3 col-sm-6">
      <div class="card text-white bg-success h-100">
        <div class="card-body">
          <h5 class="card-title">Orders Placed</h5>
          <p class="card-text fs-2">{{ $ordersToday }}</p>
        </div>
      </div>
    </div>

    {{-- Open Orders --}}
    <div class="col-lg-3 col-sm-6">
      <div class="card text-white bg-warning h-100">
        <div class="card-body">
          <h5 class="card-title">Open Orders</h5>
          <p class="card-text fs-2">{{ $openOrders }}</p>
        </div>
      </div>
    </div>

    {{-- Payments Today --}}
    <div class="col-lg-3 col-sm-6">
      <div class="card text-white bg-info h-100">
        <div class="card-body">
          <h5 class="card-title">Payments Today</h5>
          <p class="card-text fs-2">${{ number_format($paymentsToday, 2) }}</p>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mt-2">
    {{-- Free Tables --}}
    <div class="col-lg-3 col-sm-6">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="card-title">Free Tables</h6>
          <p class="card-text fs-3">{{ $freeTables }} / {{ $totalTables }}</p>
        </div>
      </div>
    </div>

    {{-- Categories --}}
    <div class="col-lg-3 col-sm-6">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="card-title">Categories</h6>
          <p class="card-text fs-3">{{ $totalCategories }}</p>
        </div>
      </div>
    </div>

    {{-- Products --}}
    <div class="col-lg-3 col-sm-6">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="card-title">Products</h6>
          <p class="card-text fs-3">{{ $totalProducts }}</p>
        </div>
      </div>
    </div>

    {{-- Tables Total --}}
    <div class="col-lg-3 col-sm-6">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="card-title">Total Tables</h6>
          <p class="card-text fs-3">{{ $totalTables }}</p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
