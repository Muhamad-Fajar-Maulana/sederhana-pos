@extends('layouts.app')

@section('content')
<div class="mb-4 animate-in">
    <h2 style="font-weight: 700;">📦 Suplai Barang Masuk</h2>
    <p class="text-muted text-sm" style="margin-top: 4px;">Catat setiap penambahan stok dari supplier untuk menjaga akurasi inventaris.</p>
</div>

@if(session('success'))<div class="alert alert-success animate-in">✅ {{ session('success') }}</div>@endif

<div class="d-flex gap-4 animate-in">
    <div class="glass-card" style="flex: 1; align-self: flex-start;">
        <h3 style="font-weight: 600; margin-bottom: 1rem;"><i data-lucide="truck" width="18" style="vertical-align: middle; margin-right: 6px; color: var(--accent-cyan);"></i> Tambah Stok</h3>
        <form action="{{ route('stockins.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Pilih Produk</label>
                <select name="product_id" class="form-control" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $p)
                    <option value="{{ $p->id }}">{{ $p->name }} (Stok: {{ $p->stock }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Jumlah Masuk</label>
                <input type="number" name="quantity" class="form-control" placeholder="Contoh: 50" required min="1">
            </div>
            <div class="form-group">
                <label>Nama Supplier (Opsional)</label>
                <input type="text" name="supplier" class="form-control" placeholder="Contoh: PT. Makmur Jaya">
            </div>
            <div class="form-group">
                <label>Catatan (Opsional)</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Catatan tambahan..."></textarea>
            </div>
            <button class="btn btn-primary" style="width: 100%; padding: 0.75rem;"><i data-lucide="plus" width="16"></i> Tambah Stok</button>
        </form>
    </div>

    <div class="glass-card" style="flex: 2;">
        <h3 style="font-weight: 600; margin-bottom: 1rem;">Riwayat Suplai</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th class="text-center">Jumlah</th>
                    <th>Supplier</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stockIns as $si)
                <tr>
                    <td class="text-sm">{{ $si->created_at->format('d M Y, H:i') }}</td>
                    <td style="font-weight: 600;">{{ $si->product->name ?? '-' }}</td>
                    <td class="text-center"><span class="badge badge-success">+{{ $si->quantity }}</span></td>
                    <td class="text-sm">{{ $si->supplier ?: '—' }}</td>
                    <td class="text-sm text-muted">{{ Str::limit($si->notes, 40) ?: '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted" style="padding: 2rem;">Belum ada catatan suplai barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
