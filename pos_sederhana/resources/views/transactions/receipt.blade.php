<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #INV-{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Courier New', Courier, monospace; background: #1a1a2e; display: flex; justify-content: center; padding: 30px; min-height: 100vh; }
        .receipt { background: #fff; color: #000; width: 320px; padding: 24px 20px; border-radius: 8px; box-shadow: 0 20px 60px rgba(0,0,0,0.5); position: relative; }
        .receipt::after { content: ''; position: absolute; bottom: -10px; left: 5%; right: 5%; height: 10px; background: repeating-conic-gradient(#fff 0% 25%, transparent 0% 50%) 0 0 / 20px 10px; }
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        .dashed { border-top: 1px dashed #888; margin: 10px 0; }
        .flex-row { display: flex; justify-content: space-between; }
        .item { font-size: 0.88em; margin-bottom: 5px; }
        .shop-name { font-size: 1.3em; font-weight: bold; letter-spacing: 1px; margin-bottom: 3px; }
        .total-row { font-size: 1.2em; font-weight: bold; margin-top: 6px; padding-top: 6px; border-top: 2px solid #000; }
        .badge-pm { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 0.75em; font-weight: bold; background: #e0e7ff; color: #3730a3; margin-top: 4px; }
        .actions { margin-top: 20px; display: flex; gap: 8px; }
        .actions a, .actions button { flex: 1; padding: 12px; border: none; border-radius: 6px; font-family: inherit; font-weight: bold; font-size: 0.95em; cursor: pointer; text-align: center; text-decoration: none; }
        .btn-print { background: #4f46e5; color: white; }
        .btn-back { background: #e5e7eb; color: #374151; }
        @media print {
            body { background: white; padding: 0; }
            .receipt { box-shadow: none; width: 100%; padding: 0; border-radius: 0; }
            .receipt::after { display: none; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="text-center">
            <div class="shop-name">⚡ ModernPos</div>
            <div style="font-size: 0.8em;">Jl. Contoh Alamat No. 123</div>
            <div style="font-size: 0.8em;">Telp: 0812-3456-7890</div>
        </div>

        <div class="dashed"></div>

        <div style="font-size: 0.82em;">
            <div class="flex-row"><span>No: INV-{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</span><span>{{ $transaction->created_at->format('d/m/y H:i') }}</span></div>
            <div>Kasir: Admin</div>
            <div class="badge-pm">{{ strtoupper($transaction->payment_method ?? 'CASH') }}</div>
        </div>

        <div class="dashed"></div>

        @foreach($transaction->items as $item)
        <div class="item">
            <div class="bold">{{ $item->product->name ?? 'Produk Terhapus' }}</div>
            <div class="flex-row">
                <span>{{ $item->quantity }} x {{ number_format($item->price, 0, ',', '.') }}</span>
                <span>{{ number_format($item->quantity * $item->price, 0, ',', '.') }}</span>
            </div>
        </div>
        @endforeach

        <div class="dashed"></div>

        <div style="font-size: 0.88em;">
            <div class="flex-row"><span>Subtotal</span><span>{{ number_format($transaction->subtotal, 0, ',', '.') }}</span></div>
            @if($transaction->discount > 0)
            <div class="flex-row" style="color: #dc2626;"><span>Diskon</span><span>-{{ number_format($transaction->discount, 0, ',', '.') }}</span></div>
            @endif
            @if($transaction->tax > 0)
            <div class="flex-row"><span>Pajak (PPN)</span><span>{{ number_format($transaction->tax, 0, ',', '.') }}</span></div>
            @endif
            <div class="flex-row total-row"><span>TOTAL</span><span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span></div>
        </div>

        <div class="dashed"></div>

        <div style="font-size: 0.88em;">
            <div class="flex-row"><span>Tunai</span><span>{{ number_format($transaction->paid_amount, 0, ',', '.') }}</span></div>
            <div class="flex-row"><span>Kembali</span><span>{{ number_format($transaction->change, 0, ',', '.') }}</span></div>
        </div>

        <div class="dashed"></div>
        <div class="text-center" style="font-size: 0.82em; margin-top: 12px; line-height: 1.5;">
            Terima kasih atas kunjungan Anda!<br>
            Barang yang sudah dibeli tidak<br>dapat ditukar/dikembalikan.
        </div>

        <div class="actions no-print">
            <button onclick="window.print()" class="btn-print">🖨️ Cetak Struk</button>
            <a href="{{ route('pos.index') }}" class="btn-back">&larr; Kasir</a>
        </div>
    </div>
</body>
</html>
