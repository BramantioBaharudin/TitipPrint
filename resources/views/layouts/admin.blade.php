<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="TitipPrint Admin Dashboard - Kelola pesanan cetak dokumen.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard - TitipPrint Admin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-bg min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-[200px] min-h-screen bg-white border-r border-border flex flex-col fixed left-0 top-0 z-40">
        <!-- Logo -->
        <div class="p-5 pb-2">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <svg width="32" height="32" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="40" height="40" rx="8" fill="#1B3A5C"/>
                    <path d="M10 14h20v2H10z" fill="#E8772E"/>
                    <path d="M12 18h16v10H12z" fill="white" fill-opacity="0.9"/>
                    <path d="M14 22h12v2H14z" fill="#E8772E" fill-opacity="0.5"/>
                    <path d="M14 26h8v1H14z" fill="#E8772E" fill-opacity="0.3"/>
                    <circle cx="26" cy="12" r="3" fill="#E8772E"/>
                    <path d="M25 10l3 2-3 2z" fill="white"/>
                </svg>
                <span class="text-primary font-bold text-base">titiprint</span>
            </a>
            <p class="text-[11px] text-text-muted mt-1">Solusi Cetak Terpercaya</p>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 mt-4">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium mb-1 transition-colors
               {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white' : 'text-text-muted hover:bg-gray-100' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                Dashboard
            </a>
            <a href="{{ route('admin.history') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium mb-1 transition-colors
               {{ request()->routeIs('admin.history') ? 'bg-primary text-white' : 'text-text-muted hover:bg-gray-100' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Order History
            </a>
        </nav>

        <!-- New Print Order Button -->
        <div class="p-4">
            <a href="{{ route('order') }}" class="flex items-center justify-center gap-2 w-full py-3 bg-primary text-white rounded-xl font-semibold text-sm hover:bg-primary-dark transition-colors shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                New Print Order
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-[200px]">
        <!-- Top Header -->
        <header class="bg-white border-b border-border px-8 py-4 flex items-center justify-between sticky top-0 z-30">
            <h1 class="text-2xl font-bold text-primary">@yield('page-title', 'Dashboard')</h1>
            <div class="flex items-center gap-4">
                <button class="relative text-text-muted hover:text-text transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </button>
                <div class="text-right">
                    <p class="text-sm font-semibold text-text">Admin Area</p>
                    <p class="text-xs text-text-muted">Operator Mode</p>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="p-8">
            @yield('content')
        </div>
    </main>
</body>
</html>
