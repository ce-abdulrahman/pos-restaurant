<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'POS Restaurant')</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  @stack('styles')
</head>
<body class="vh-100 d-flex flex-column">

  @include('layouts.partials.navbar')

  <div class="flex-grow-1 d-flex overflow-hidden">
    @include('layouts.partials.sidebar')

    <main class="flex-grow-1 overflow-auto p-4">
      @yield('content')
    </main>
  </div>

  <!-- Bootstrap JS bundle (Popper + JS) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
