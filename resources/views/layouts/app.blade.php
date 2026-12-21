<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Curio Inventory') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Curio Shop</a>

        <div class="d-flex align-items-center gap-2 flex-wrap">

            <a href="{{ route('pos.index') }}" class="btn btn-warning btn-sm fw-bold">💰 SELL</a>
            <a href="{{ route('products.index') }}" class="nav-link text-white">Products</a>
            <a href="{{ route('categories.index') }}" class="nav-link text-white">Categories</a>
            <a href="{{ route('products.labels') }}" class="nav-link text-white">Labels</a>
            <a href="{{ route('reports.index') }}" class="nav-link text-white">Reports</a>
            <a href="{{ route('sales.index') }}" class="nav-link text-white">Sales Receipts</a>
            <a href="{{ route('scan.index') }}" class="nav-link text-white">Scan</a>

            @auth
                @if(auth()->user()->isOwner())
                    <a href="{{ route('stores.index') }}" class="nav-link text-white">Stores</a>
                @endif

                @if(auth()->user()->isOwner())
                    <span class="badge bg-warning text-dark">Owner — All Stores</span>
                @elseif(auth()->user()->store)
                    <span class="badge bg-info">{{ auth()->user()->store->name }}</span>
                @endif

                <span class="text-white-50 small ms-2">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">Logout</button>
                </form>
            @endauth

        </div>
    </div>
</nav>

<main class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>