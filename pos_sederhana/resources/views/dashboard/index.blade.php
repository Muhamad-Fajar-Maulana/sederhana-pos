@extends('layouts.app')

@section('content')
<div class="animate-in mb-4">
    <h2 style="font-weight: 700; font-size: 1.5rem;">👋 Selamat Datang di ModernPos</h2>
    <p class="text-muted" style="margin-top: 4px;">Ringkasan penjualan Anda — {{ \Carbon\Carbon::today()->format('l, d F Y') }}</p>
</div>

<div class="d-flex gap-4 mb-4 animate-in">
    <div class="stat-card indigo" style="flex: 1;">
        <div class="d-flex justify-between align-center">
            <div>
                <div class="stat-label">Pendapatan Hari Ini</div>
                <div class="stat-value">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
            </div>
            <div class="stat-icon"><i data-lucide="wallet" width="24"></i></div>
        </div>
    </div>
    <div class="stat-card green" style="flex: 1;">
        <div class="d-flex justify-between align-center">
            <div>
                <div class="stat-label">Transaksi Sukses</div>
                <div class="stat-value">{{ $todayOrders }}</div>
            </div>
            <div class="stat-icon"><i data-lucide="check-circle" width="24"></i></div>
        </div>
    </div>
    <div class="stat-card amber" style="flex: 1;">
        <div class="d-flex justify-between align-center">
            <div>
                <div class="stat-label">Total Produk</div>
                <div class="stat-value">{{ $totalProducts }}</div>
            </div>
            <div class="stat-icon"><i data-lucide="box" width="24"></i></div>
        </div>
    </div>
</div>

<div class="d-flex gap-4 animate-in">
    <div class="glass-card" style="flex: 2;">
        <h3 style="margin-bottom: 1rem; font-weight: 600;"><i data-lucide="trending-up" width="18" style="vertical-align: middle; margin-right: 6px; color: var(--accent-cyan);"></i> 5 Produk Paling Laris</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th class="text-center">Terjual</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topItems as $i => $item)
                <tr>
                    <td>@if($i==0)🥇 @elseif($i==1)🥈 @elseif($i==2)🥉 @else #{{ $i+1 }} @endif</td>
                    <td style="font-weight: 600;">{{ $item->product->name ?? '-' }}</td>
                    <td><span class="badge badge-ghost">{{ $item->product && $item->product->category ? $item->product->category->name : '-' }}</span></td>
                    <td class="text-center"><span class="badge badge-success">{{ $item->total_sold }}</span></td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted" style="padding: 2rem;">Belum ada penjualan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="glass-card" style="flex: 1; align-self: flex-start; text-align: center; padding: 2.5rem 1.5rem;">
        <div style="margin-bottom: 1.5rem;"><i data-lucide="shopping-bag" width="56" height="56" style="color: var(--primary); opacity: 0.7;"></i></div>
        <h3 style="font-weight: 700; margin-bottom: 0.5rem;">Mulai Berjualan</h3>
        <p class="text-muted text-sm" style="margin-bottom: 1.5rem;">Buka layar kasir dan proses transaksi pelanggan Anda dengan cepat.</p>
        <a href="{{ route('pos.index') }}" class="btn btn-primary" style="width: 100%; padding: 0.85rem;"><i data-lucide="zap" width="16"></i> Buka Kasir</a>
    </div>
</div>
@endsection
