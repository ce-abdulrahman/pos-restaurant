<div class="offcanvas offcanvas-start bg-light" tabindex="-1" id="sidebar">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Menu</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body p-0">
    <nav class="nav flex-column">
      <a class="nav-link {{ request()->routeIs('dashboard')? 'active':'' }}" href="{{ route('dashboard') }}">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
      <hr class="mx-2">
      <span class="nav-link text-muted small px-3">Menu</span>
      <a class="nav-link {{ request()->routeIs('categories.*')? 'active':'' }}" href="{{ route('categories.index') }}">
        <i class="bi bi-list-ul"></i> Categories
      </a>
      <a class="nav-link {{ request()->routeIs('products.*')? 'active':'' }}" href="{{ route('products.index') }}">
        <i class="bi bi-basket"></i> Products
      </a>
      <hr class="mx-2">
      <span class="nav-link text-muted small px-3">Operations</span>
      <a class="nav-link {{ request()->routeIs('tables.*')? 'active':'' }}" href="{{ route('tables.index') }}">
        <i class="bi bi-people"></i> Tables
      </a>
      <a class="nav-link {{ request()->routeIs('orders.*')? 'active':'' }}" href="{{ route('orders.index') }}">
        <i class="bi bi-receipt"></i> Orders
      </a>
      <a class="nav-link {{ request()->routeIs('payments.*')? 'active':'' }}" href="{{ route('payments.index') }}">
        <i class="bi bi-cash-stack"></i> Payments
      </a>
      <hr class="mx-2">
      @can('view reports')
        <a class="nav-link {{ request()->routeIs('reports.*')? 'active':'' }}" href="{{ route('reports.index') }}">
          <i class="bi bi-bar-chart-line"></i> Reports
        </a>
      @endcan
      @can('view kitchen')
        <a class="nav-link {{ request()->is('kitchen*')? 'active':'' }}" href="{{ url('kitchen') }}">
          <i class="bi bi-egg-fried"></i> Kitchen
        </a>
      @endcan
      <hr class="mx-2">
      <a class="nav-link {{ request()->routeIs('settings.*')? 'active':'' }}" href="{{ route('settings.index') }}">
        <i class="bi bi-gear"></i> Settings
      </a>
    </nav>
  </div>
</div>
