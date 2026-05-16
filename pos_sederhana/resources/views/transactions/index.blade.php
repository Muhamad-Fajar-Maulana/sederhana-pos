@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-center mb-4 animate-in">
    <div>
        <h2 style="font-weight: 700;">🧾 Riwayat Transaksi</h2>
        <p class="text-muted text-sm" style="margin-top: 4px;">Seluruh catatan penjualan termasuk pajak, diskon, dan metode pembayaran.</p>
    </div>
    <a href="{{ route('transactions.export') }}" class="btn btn-success" style="padding: 0.6rem 1.2rem;"><i data-lucide="download" width="16"></i> Export CSV</a>
</div>

<div class="glass-card animate-in">
    <table class="table">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Detail Item</th>
                <th>Ringkasan</th>
                <th>Pembayaran</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
            <tr>
                <td>
                    <div style="font-weight: 700;">#INV-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</div>
                    <div class="text-muted text-sm">{{ $trx->created_at->format('d M Y, H:i') }}</div>
                    <span class="badge {{ $trx->payment_method == 'cash' ? 'badge-success' : ($trx->payment_method == 'qris' ? 'badge-info' : 'badge-warning') }}" style="margin-top: 4px;">
                        {{ strtoupper($trx->payment_method ?? 'CASH') }}
                    </span>
                </td>
                <td>
                    <ul style="margin: 0; padding-left: 14px; font-size: 0.82rem; color: var(--text-secondary);">
                        @foreach($trx->items as $item)
                        <li>{{ $item->quantity }}x <strong>{{ $item->product->name ?? 'Terhapus' }}</strong></li>
                        @endforeach
                    </ul>
                </td>
                <td class="text-sm">
                    Sub: <span style="font-weight: 600;">Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</span><br>
                    Diskon: <span style="color: var(--danger);">-Rp {{ number_format($trx->discount, 0, ',', '.') }}</span><br>
                    Pajak: <span class="text-muted">+Rp {{ number_format($trx->tax, 0, ',', '.') }}</span>
                </td>
                <td>
                    <div style="font-weight: 700; color: var(--accent-cyan); font-size: 1.05rem;">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</div>
                    <div class="text-sm text-muted">Bayar: Rp {{ number_format($trx->paid_amount, 0, ',', '.') }}</div>
                    <div class="text-sm" style="color: var(--success);">Kembali: Rp {{ number_format($trx->change, 0, ',', '.') }}</div>
                </td>
                <td class="text-center">
                    <a href="{{ route('transactions.receipt', $trx->id) }}" class="btn btn-primary" style="padding: 5px 12px; font-size: 0.8rem;" target="_blank"><i data-lucide="printer" width="14"></i> Struk</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted" style="padding: 2.5rem;">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
