@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-center mb-4 animate-in">
    <div>
        <h2 style="font-weight: 700;">🛒 Kasir (POS)</h2>
        <div class="d-flex gap-2 flex-wrap mt-2">
            <a href="{{ route('pos.index') }}" class="filter-pill {{ !request('category_id') ? 'active' : '' }}">Semua</a>
            @foreach($categories as $cat)
            <a href="{{ route('pos.index', ['category_id' => $cat->id]) }}" class="filter-pill {{ request('category_id') == $cat->id ? 'active' : '' }}">{{ $cat->name }}</a>
            @endforeach
        </div>
    </div>
    @if($heldOrders->count())
    <div class="d-flex gap-2 flex-wrap">
        @foreach($heldOrders as $held)
        <a href="{{ route('pos.resume', $held->id) }}" class="held-order-chip" title="Lanjutkan pesanan">
            <i data-lucide="pause-circle" width="14"></i> {{ $held->label }}
        </a>
        @endforeach
    </div>
    @endif
</div>

@if(session('success'))<div class="alert alert-success animate-in">✅ {{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger animate-in">⚠️ {{ session('error') }}</div>@endif

<div class="d-flex gap-4" style="height: calc(100vh - 180px);">
    <!-- LEFT: Products -->
    <div style="flex: 2.2; display: flex; flex-direction: column;" class="glass-card">
        <!-- Barcode Scanner Input -->
        <div style="margin-bottom: 1rem; position: relative;">
            <i data-lucide="scan-barcode" width="18" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
            <input type="text" id="barcodeInput" class="form-control" placeholder="Scan atau ketik barcode di sini..." style="padding-left: 38px; font-size: 0.9rem;" autofocus>
            <div id="barcodeStatus" style="font-size: 0.78rem; margin-top: 4px; color: var(--text-muted); display: none;"></div>
        </div>

        <div style="flex: 1; overflow-y: auto;">
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 0.75rem;">
                @foreach($products as $product)
                <div class="product-card" onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->stock }})">
                    <div class="product-emoji">📦</div>
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <div class="stock-badge">{{ $product->stock }}</div>
                </div>
                @endforeach
                @if($products->isEmpty())
                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: var(--text-muted);">Tidak ada produk tersedia.</div>
                @endif
            </div>
        </div>
    </div>

    <!-- RIGHT: Cart -->
    <div style="flex: 1.3; display: flex; flex-direction: column;" class="glass-card">
        <div class="d-flex justify-between align-center" style="padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-subtle); margin-bottom: 0.75rem;">
            <h3 style="font-weight: 700; font-size: 1rem;">🧾 Keranjang</h3>
            <!-- Hold Order Button -->
            <button type="button" class="btn btn-ghost" style="padding: 4px 10px; font-size: 0.78rem;" onclick="holdCurrentOrder()" title="Tunda pesanan ini">
                <i data-lucide="pause" width="14"></i> Tunda
            </button>
        </div>

        <div id="cartItems" style="flex: 1; overflow-y: auto; margin-bottom: 0.75rem;">
            <div class="text-center text-muted" style="margin-top: 2.5rem;">
                <i data-lucide="shopping-cart" width="40" style="opacity: 0.3; margin-bottom: 8px;"></i>
                <p style="font-size: 0.85rem;">Keranjang kosong</p>
            </div>
        </div>

        <!-- Totals area -->
        <div style="border-top: 1px dashed var(--border-subtle); padding-top: 0.75rem; margin-top: auto;">

            <div class="d-flex justify-between text-sm mb-1">
                <span class="text-muted">Subtotal</span>
                <span id="cartSubtotal" style="font-weight: 600;">Rp 0</span>
            </div>
            <div class="d-flex justify-between align-center text-sm mb-1">
                <span class="d-flex align-center gap-2 text-muted">Diskon <input type="number" id="inputDiscount" style="width: 75px; padding: 2px 6px; border-radius: 4px; border: 1px solid var(--border-subtle); background: var(--bg-input); color: var(--text-primary); font-family: inherit; font-size: 0.8rem;" min="0" value="0" oninput="calculateTotal()"></span>
                <span id="cartDiscountText" style="color: var(--danger); font-weight: 600;">- Rp 0</span>
            </div>
            <div class="d-flex justify-between align-center text-sm mb-2">
                <span class="d-flex align-center gap-2 text-muted">PPN <input type="number" id="inputTax" style="width: 48px; padding: 2px 6px; border-radius: 4px; border: 1px solid var(--border-subtle); background: var(--bg-input); color: var(--text-primary); font-family: inherit; font-size: 0.8rem;" min="0" max="100" value="0" oninput="calculateTotal()"> %</span>
                <span id="cartTaxText" style="font-weight: 600;">+ Rp 0</span>
            </div>

            <div class="d-flex justify-between" style="font-size: 1.15rem; font-weight: 700; border-top: 1px solid var(--border-subtle); padding-top: 8px; margin-bottom: 10px;">
                <span>Total</span>
                <span id="cartTotal" style="color: var(--accent-cyan);">Rp 0</span>
            </div>

            <!-- Payment Method -->
            <div style="margin-bottom: 10px;">
                <label style="font-size: 0.78rem; color: var(--text-muted); font-weight: 600; margin-bottom: 6px; display: block;">METODE BAYAR</label>
                <div class="d-flex gap-2" id="paymentMethods">
                    <div class="payment-option selected" data-method="cash" onclick="selectPayment(this)"><i data-lucide="banknote" width="14"></i> Tunai</div>
                    <div class="payment-option" data-method="qris" onclick="selectPayment(this)"><i data-lucide="qr-code" width="14"></i> QRIS</div>
                    <div class="payment-option" data-method="transfer" onclick="selectPayment(this)"><i data-lucide="smartphone" width="14"></i> Transfer</div>
                </div>
            </div>

            <form action="{{ route('pos.checkout') }}" method="POST" id="checkoutForm">
                @csrf
                <input type="hidden" name="cart" id="cartData">
                <input type="hidden" name="subtotal" id="formSubtotal">
                <input type="hidden" name="tax" id="formTax">
                <input type="hidden" name="discount" id="formDiscount">
                <input type="hidden" name="total_amount" id="formTotalAmount">
                <input type="hidden" name="payment_method" id="formPaymentMethod" value="cash">

                <div class="form-group" style="margin-bottom: 8px;">
                    <label style="font-size: 0.8rem;">Uang Diterima (Rp)</label>
                    <input type="number" name="paid_amount" id="paidAmount" class="form-control" required style="font-size: 1.05rem; font-weight: 700;" placeholder="0" min="0" oninput="calculateChange()">
                </div>

                <div class="d-flex justify-between mb-2" style="font-size: 0.95rem;">
                    <span class="text-muted">Kembalian</span>
                    <span id="changeAmount" style="font-weight: 700; color: var(--text-muted);">Rp 0</span>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem; font-size: 1rem; border-radius: var(--radius-md);" id="btnCheckout" disabled>
                    <i data-lucide="check" width="18"></i> Proses Pembayaran
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Hold Order Modal (Hidden form) -->
<form action="{{ route('pos.hold') }}" method="POST" id="holdForm" style="display: none;">
    @csrf
    <input type="hidden" name="label" id="holdLabel">
    <input type="hidden" name="cart_data" id="holdCartData">
</form>

@push('scripts')
<script>
let cart = {};
let subtotalAmount = 0;
let finalTotalAmount = 0;

function formatRupiah(n) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n);
}

function selectPayment(el) {
    document.querySelectorAll('.payment-option').forEach(e => e.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('formPaymentMethod').value = el.dataset.method;
    lucide.createIcons();
}

function addToCart(id, name, price, stock) {
    if (stock <= 0) return alert('Stok habis!');
    if (cart[id]) {
        if (cart[id].qty < stock) cart[id].qty++;
        else return alert('Stok tidak mencukupi!');
    } else {
        cart[id] = { name, price, qty: 1, stock };
    }
    renderCart();
}

function updateQty(id, change) {
    if (!cart[id]) return;
    let nq = cart[id].qty + change;
    if (nq > 0) {
        if (nq <= cart[id].stock) cart[id].qty = nq;
        else return alert('Stok tidak mencukupi!');
    } else { delete cart[id]; }
    renderCart();
}

function renderCart() {
    let html = '';
    subtotalAmount = 0;
    let items = [];
    for (const [id, item] of Object.entries(cart)) {
        subtotalAmount += item.price * item.qty;
        items.push({ id, quantity: item.qty });
        html += `<div class="cart-item">
            <div style="flex: 1; min-width: 0;">
                <div style="font-weight: 600; font-size: 0.88rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${item.name}</div>
                <div style="color: var(--accent-cyan); font-size: 0.8rem; font-weight: 500;">${formatRupiah(item.price)}</div>
            </div>
            <div class="d-flex align-center gap-2" style="margin-left: 8px;">
                <button type="button" class="qty-btn" onclick="updateQty(${id},-1)">−</button>
                <span style="font-weight: 700; width: 22px; text-align: center; font-size: 0.88rem;">${item.qty}</span>
                <button type="button" class="qty-btn" onclick="updateQty(${id},1)">+</button>
            </div>
        </div>`;
    }
    document.getElementById('cartItems').innerHTML = html || '<div class="text-center text-muted" style="margin-top:2.5rem;"><p style="font-size:0.85rem;">Keranjang kosong</p></div>';
    document.getElementById('cartSubtotal').innerText = formatRupiah(subtotalAmount);
    document.getElementById('cartData').value = JSON.stringify(items);
    calculateTotal();
}

function calculateTotal() {
    let disc = parseFloat(document.getElementById('inputDiscount').value) || 0;
    let taxRate = parseFloat(document.getElementById('inputTax').value) || 0;
    let after = Math.max(subtotalAmount - disc, 0);
    let tax = after * (taxRate / 100);
    finalTotalAmount = after + tax;
    document.getElementById('cartDiscountText').innerText = '- ' + formatRupiah(disc);
    document.getElementById('cartTaxText').innerText = '+ ' + formatRupiah(tax);
    document.getElementById('cartTotal').innerText = formatRupiah(finalTotalAmount);
    document.getElementById('formSubtotal').value = subtotalAmount;
    document.getElementById('formDiscount').value = disc;
    document.getElementById('formTax').value = tax;
    document.getElementById('formTotalAmount').value = finalTotalAmount;
    calculateChange();
}

function calculateChange() {
    let paid = parseFloat(document.getElementById('paidAmount').value) || 0;
    let change = paid - finalTotalAmount;
    let btn = document.getElementById('btnCheckout');
    let cs = document.getElementById('changeAmount');
    if (subtotalAmount === 0) { cs.innerText = 'Rp 0'; cs.style.color = 'var(--text-muted)'; btn.disabled = true; return; }
    if (change >= 0) { cs.innerText = formatRupiah(change); cs.style.color = 'var(--success)'; btn.disabled = false; }
    else { cs.innerText = 'Kurang!'; cs.style.color = 'var(--danger)'; btn.disabled = true; }
}

// Barcode scanner
document.getElementById('barcodeInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        let barcode = this.value.trim();
        if (!barcode) return;
        let status = document.getElementById('barcodeStatus');
        status.style.display = 'block';
        status.innerText = '🔍 Mencari...';
        status.style.color = 'var(--text-muted)';
        fetch('{{ route("pos.barcode") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ barcode })
        })
        .then(r => r.json())
        .then(data => {
            if (data.found) {
                addToCart(data.id, data.name, data.price, data.stock);
                status.innerText = '✅ ' + data.name + ' ditambahkan!';
                status.style.color = 'var(--success)';
                // Play beep sound
                try { let a = new AudioContext(); let o = a.createOscillator(); o.type = 'sine'; o.frequency.value = 1200; o.connect(a.destination); o.start(); o.stop(a.currentTime + 0.1); } catch(err){}
            } else {
                status.innerText = '❌ Barcode tidak ditemukan';
                status.style.color = 'var(--danger)';
            }
            this.value = '';
            setTimeout(() => { status.style.display = 'none'; }, 2500);
        });
    }
});

// Hold order
function holdCurrentOrder() {
    if (Object.keys(cart).length === 0) return alert('Keranjang kosong, tidak ada yang bisa ditunda.');
    let label = prompt('Beri nama untuk pesanan ini (misal: Pelanggan A):', 'Pelanggan');
    if (!label) return;
    document.getElementById('holdLabel').value = label;
    document.getElementById('holdCartData').value = JSON.stringify(cart);
    document.getElementById('holdForm').submit();
}

// Resume from held order (check session flash)
@if(session('resumed_cart'))
(function() {
    try {
        let data = @json(session('resumed_cart'));
        let parsed = JSON.parse(data);
        cart = parsed;
        renderCart();
    } catch(e) { console.error('Failed to resume cart', e); }
})();
@endif
</script>
@endpush
@endsection
