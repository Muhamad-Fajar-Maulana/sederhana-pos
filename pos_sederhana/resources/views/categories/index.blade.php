@extends('layouts.app')

@section('content')
<div class="mb-4 animate-in">
    <h2 style="font-weight: 700;">📑 Kategori Produk</h2>
    <p class="text-muted text-sm" style="margin-top: 4px;">Kelompokkan produk untuk mempercepat pencarian saat transaksi.</p>
</div>

@if(session('success'))<div class="alert alert-success animate-in">✅ {{ session('success') }}</div>@endif

<div class="d-flex gap-4 animate-in">
    <div class="glass-card" style="flex: 1; align-self: flex-start;">
        <h3 style="font-weight: 600; margin-bottom: 1rem;">Tambah Kategori</h3>
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Minuman Dingin" required>
            </div>
            <button class="btn btn-primary" style="width: 100%; padding: 0.75rem;"><i data-lucide="plus" width="16"></i> Simpan</button>
        </form>
    </div>

    <div class="glass-card" style="flex: 2;">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th class="text-center">Produk</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td style="font-weight: 600;">{{ $cat->name }}</td>
                    <td class="text-center"><span class="badge badge-info">{{ $cat->products_count }} item</span></td>
                    <td class="text-right">
                        <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 4px 10px;"><i data-lucide="trash-2" width="14"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center text-muted" style="padding: 2rem;">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
