@extends('layouts.app')

@section('content')
<div class="mb-4 animate-in">
    <h2 style="font-weight: 700;">Tambah Produk Baru</h2>
    <a href="{{ route('products.index') }}" class="text-muted text-sm" style="text-decoration: none; border-bottom: 1px dashed var(--text-muted); padding-bottom: 1px;">&larr; Kembali ke Daftar</a>
</div>

<div class="glass-card animate-in" style="max-width: 600px;">
    @if($errors->any())
    <div class="alert alert-danger">
        <ul style="margin:0; padding-left: 18px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Kopi Susu Aren" required>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex: 1;">
                <label>Barcode (Opsional)</label>
                <input type="text" name="barcode" class="form-control" value="{{ old('barcode') }}" placeholder="8991234567890">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Kategori</label>
                <select name="category_id" class="form-control">
                    <option value="">-- Tanpa Kategori --</option>
                    @foreach($categories as $cat)<option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="d-flex gap-4">
            <div class="form-group" style="flex: 1;">
                <label>Harga (Rp)</label>
                <input type="number" name="price" class="form-control" value="{{ old('price') }}" placeholder="25000" required min="0">
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Stok Awal</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock', 0) }}" required min="0">
            </div>
        </div>
        <div class="form-group">
            <label>Deskripsi (Opsional)</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi singkat...">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary mt-2" style="width: 100%; padding: 0.85rem;">Simpan Produk</button>
    </form>
</div>
@endsection
