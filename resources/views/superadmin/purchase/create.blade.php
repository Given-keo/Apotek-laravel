@extends("superadmin.layouts.app")
@section("content_title", "Tambah Pembelian")
@section("content")
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-plus mr-2"></i>Transaksi Pembelian dari Supplier</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('superadmin.purchase.store') }}" method="POST" id="purchase-form">
                    @csrf
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="supplier_id">Supplier <span class="text-danger">*</span></label>
                                <select name="supplier_id" id="supplier_id" class="form-control" required>
                                    <option value="">-- Pilih Supplier --</option>
                                    @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->nama_supplier }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="transaction_date">Tanggal Transaksi <span class="text-danger">*</span></label>
                                <input type="date" name="transaction_date" id="transaction_date" 
                                       class="form-control" value="{{ old('transaction_date', date('Y-m-d')) }}" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="payment_method">Metode Pembayaran</label>
                                <select name="payment_method" id="payment_method" class="form-control" required>
                                    <option value="cash">Cash/Tunai</option>
                                    <option value="transfer">Transfer</option>
                                    <option value="credit">Tempo/Kredit</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Product Selection -->
                    <div class="form-group">
                        <label for="product-select"><i class="fas fa-box mr-1"></i>Pilih Produk</label>
                        <select id="product-select" class="form-control">
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}" 
                                    data-name="{{ $product->name }}"
                                    data-price="{{ $product->purchase_price }}"
                                    data-stock="{{ $product->stock }}">
                                {{ $product->name }} (Stok: {{ $product->stock }}) - Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Cart Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered" id="cart-table">
                            <thead class="bg-light">
                                <tr>
                                    <th width="40%">Produk</th>
                                    <th width="15%">Qty</th>
                                    <th width="20%">Harga Beli</th>
                                    <th width="15%">Subtotal</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="cart-items">
                                <!-- Items will be added here via JavaScript -->
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Subtotal:</strong></td>
                                    <td colspan="2"><strong id="subtotal">Rp 0</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-right">
                                        <strong>Diskon:</strong>
                                    </td>
                                    <td colspan="2">
                                        <input type="number" name="discount" id="discount" 
                                               class="form-control" value="0" min="0" onchange="calculateTotal()">
                                    </td>
                                </tr>
                                <tr class="bg-success text-white">
                                    <td colspan="3" class="text-right"><strong>TOTAL:</strong></td>
                                    <td colspan="2"><strong id="total">Rp 0</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Additional Info -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_status">Status Pembayaran</label>
                                <select name="payment_status" id="payment_status" class="form-control" required>
                                    <option value="paid">Lunas</option>
                                    <option value="unpaid">Belum Lunas</option>
                                    <option value="partial">Tempo (Sebagian)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="paid_amount">Jumlah Dibayar</label>
                                <input type="number" name="paid_amount" id="paid_amount" 
                                       class="form-control" value="0" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Catatan tambahan..."></textarea>
                    </div>

                    <!-- Hidden inputs untuk items -->
                    <div id="hidden-items"></div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-success btn-lg" onclick="prepareItems()">
                            <i class="fas fa-save mr-2"></i>Simpan Pembelian
                        </button>
                        <a href="{{ route('superadmin.purchase.index') }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times mr-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<input type="hidden" name="items" id="items-json" value='[]'>

@push('script')
<script>
let cart = [];

function formatCurrency(num) {
    return 'Rp ' + num.toLocaleString('id-ID');
}

function addToCart(productId, productName, price, stock) {
    const existingItem = cart.find(item => item.product_id === productId);
    
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({
            product_id: productId,
            product_name: productName,
            price: parseFloat(price),
            quantity: 1,
            batch_number: '',
            expiry_date: ''
        });
    }
    
    renderCart();
}

function renderCart() {
    const cartItems = document.getElementById('cart-items');
    let html = '';
    let subtotal = 0;
    
    cart.forEach((item, index) => {
        const itemSubtotal = item.price * item.quantity;
        subtotal += itemSubtotal;
        
        html += `
            <tr>
                <td>
                    <strong>${item.product_name}</strong>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <input type="text" class="form-control form-control-sm" 
                                   placeholder="No. Batch" 
                                   onchange="updateBatch(${index}, this.value)">
                        </div>
                        <div class="col-md-6">
                            <input type="date" class="form-control form-control-sm" 
                                   onchange="updateExpiry(${index}, this.value)">
                        </div>
                    </div>
                </td>
                <td>
                    <input type="number" name="items[${index}][quantity]" 
                           value="${item.quantity}" min="1"
                           class="form-control form-control-sm" 
                           onchange="updateQuantity(${index}, this.value)">
                </td>
                <td>
                    <input type="number" name="items[${index}][price]" 
                           value="${item.price}" min="0" step="0.01"
                           class="form-control form-control-sm" 
                           onchange="updatePrice(${index}, this.value)">
                </td>
                <td>${formatCurrency(itemSubtotal)}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeFromCart(${index})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    cartItems.innerHTML = html;
    document.getElementById('subtotal').textContent = formatCurrency(subtotal);
    calculateTotal();
    
    document.getElementById('items-json').value = JSON.stringify(cart);
}

function updateBatch(index, value) {
    cart[index].batch_number = value;
}

function updateExpiry(index, value) {
    cart[index].expiry_date = value;
}

function updateQuantity(index, qty) {
    cart[index].quantity = parseInt(qty);
    renderCart();
}

function updatePrice(index, price) {
    cart[index].price = parseFloat(price);
    renderCart();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
}

function calculateTotal() {
    let subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    let discount = parseInt(document.getElementById('discount').value) || 0;
    let total = subtotal - discount;
    
    document.getElementById('total').textContent = formatCurrency(total);
}

// Product selection
document.getElementById('product-select').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const productId = this.value;
    
    if (productId) {
        const productName = selectedOption.dataset.name;
        const price = selectedOption.dataset.price;
        const stock = selectedOption.dataset.stock;
        
        addToCart(productId, productName, price, stock);
        this.value = '';
    }
});

// Auto-fill paid amount when payment status is 'paid'
document.getElementById('payment_status').addEventListener('change', function() {
    if (this.value === 'paid') {
        let subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        let discount = parseInt(document.getElementById('discount').value) || 0;
        document.getElementById('paid_amount').value = subtotal - discount;
    }
});

// Prepare items sebelum submit form
function prepareItems() {
    const hiddenItemsContainer = document.getElementById('hidden-items');
    hiddenItemsContainer.innerHTML = '';
    
    cart.forEach((item, index) => {
        // Create hidden inputs untuk setiap item
        const itemDiv = document.createElement('div');
        itemDiv.innerHTML = `
            <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
            <input type="hidden" name="items[${index}][product_name]" value="${item.product_name}">
            <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
            <input type="hidden" name="items[${index}][price]" value="${item.price}">
            <input type="hidden" name="items[${index}][batch_number]" value="${item.batch_number || ''}">
            <input type="hidden" name="items[${index}][expiry_date]" value="${item.expiry_date || ''}">
        `;
        hiddenItemsContainer.appendChild(itemDiv);
    });
}
</script>
@endpush
@endsection
