@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-center mb-4 animate-in">
    <div>
        <h2 style="font-weight: 700;">📦 Daftar Produk</h2>
        <p class="text-muted text-sm" style="margin-top: 4px;">Kelola stok, harga, dan barcode produk Anda.</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary"><i data-lucide="plus" width="16"></i> Tambah Produk</a>
</div>

@if(session('success'))<div class="alert alert-success animate-in">✅ {{ session('success') }}</div>@endif

<div class="glass-card animate-in">
    <table class="table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Barcode</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>
                    <div style="font-weight: 600;">{{ $product->name }}</div>
                    <div class="text-muted text-sm">{{ Str::limit($product->description, 35) }}</div>
                </td>
                <td><span class="badge badge-ghost">{{ $product->barcode ?: '—' }}</span></td>
                <td><span class="badge badge-info">{{ $product->category->name ?? 'Tanpa Kategori' }}</span></td>
                <td style="font-weight: 600; color: var(--accent-cyan);">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td><span class="badge {{ $product->stock > 10 ? 'badge-success' : 'badge-danger' }}">{{ $product->stock }}</span></td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-ghost" style="padding: 4px 10px;"><i data-lucide="pencil" width="14"></i></a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 4px 10px;"><i data-lucide="trash-2" width="14"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted" style="padding: 2.5rem;">Belum ada produk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
