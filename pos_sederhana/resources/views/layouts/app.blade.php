<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ModernPOS — Sistem Kasir Modern</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <aside class="sidebar">
        <a href="{{ route('dashboard.index') }}" class="logo">⚡ ModernPos</a>
        
        <div class="nav-section">Menu Utama</div>
        <a href="{{ route('dashboard.index') }}" class="nav-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard" width="18"></i> Dashboard
        </a>
        <a href="{{ route('pos.index') }}" class="nav-link {{ request()->routeIs('pos.*') ? 'active' : '' }}">
            <i data-lucide="scan-barcode" width="18"></i> Kasir (POS)
        </a>

        <div class="nav-section">Manajemen</div>
        <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i data-lucide="layers" width="18"></i> Kategori
        </a>
        <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i data-lucide="package" width="18"></i> Produk
        </a>
        <a href="{{ route('stockins.index') }}" class="nav-link {{ request()->routeIs('stockins.*') ? 'active' : '' }}">
            <i data-lucide="truck" width="18"></i> Suplai Barang
        </a>

        <div class="nav-section">Laporan</div>
        <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
            <i data-lucide="receipt" width="18"></i> Riwayat Transaksi
        </a>

        <div style="margin-top: auto; padding-top: 1.5rem; border-top: 1px solid var(--border-subtle); text-align: center;">
            <div style="font-size: 0.75rem; color: var(--text-muted);">ModernPOS v3.0</div>
            <div style="font-size: 0.7rem; color: var(--text-muted); margin-top: 3px;">{{ now()->format('d M Y') }}</div>
        </div>
    </aside>

    <main class="content">
        @yield('content')
    </main>

    <script>lucide.createIcons();</script>
    @stack('scripts')
</body>
</html>
