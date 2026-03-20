@extends("superadmin.layouts.app")
@section("content_title", "Kasir / POS")
@section("content")
<div class="row">
    <!-- Left Column - Product Selection -->
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-box mr-2"></i>Pilih Produk</h5>
            </div>
            <div class="card-body">
                <!-- Barcode Search -->
                <div class="form-group">
                    <label for="barcode-input"><i class="fas fa-barcode mr-1"></i>Scan Barcode / Cari Produk</label>
                    <input type="text" id="barcode-input" class="form-control form-control-lg" 
                           placeholder="Scan barcode atau ketik nama produk..." autofocus>
                </div>

                <!-- Product Grid -->
                <div class="row" id="product-grid">
                    @foreach($products->take(20) as $product)
                    <div class="col-md-4 col-sm-6 mb-3 product-item" 
                         data-id="{{ $product->id }}" 
                         data-name="{{ $product->name }}" 
                         data-price="{{ $product->selling_price_retail }}"
                         data-stock="{{ $product->stock }}"
                         data-barcode="{{ $product->barcode }}">
                        <div class="card product-card h-100" style="cursor: pointer;">
                            <div class="card-body text-center p-2">
                                <h6 class="card-title font-weight-bold" style="font-size: 0.9rem;">{{ $product->name }}</h6>
                                <p class="card-text text-primary mb-1">
                                    <strong>Rp {{ number_format($product->selling_price_retail, 0, ',', '.') }}</strong>
                                </p>
                                <small class="text-muted">Stok: {{ $product->stock }}</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column - Cart -->
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-shopping-cart mr-2"></i>Keranjang</h5>
            </div>
            <div class="card-body p-0">
                <form id="transaction-form" action="{{ route('kasir.pos.store') }}" method="POST">
                    @csrf
                    
                    <!-- Cart Items -->
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-sm mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Produk</th>
                                    <th width="80">Qty</th>
                                    <th width="100">Subtotal</th>
                                    <th width="50"></th>
                                </tr>
                            </thead>
                            <tbody id="cart-items">
                                <!-- Items will be added here via JavaScript -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Customer Selection -->
                    <div class="p-3 bg-light border-top">
                        <div class="form-group mb-2">
                            <label for="customer_id">Customer</label>
                            <select name="customer_id" id="customer_id" class="form-control form-control-sm" required>
                                <option value="">-- Pilih Customer --</option>
                                @foreach($customers as $customer)
                                <option value="{{ $customer->kode_customer }}" 
                                        {{ $customer->tipe_customer == 'grosir' ? 'selected' : '' }}>
                                    {{ $customer->nama_customer }} ({{ $customer->tipe_customer }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="tipe_customer" id="tipe_customer" value="retail">
                    </div>

                    <!-- Summary -->
                    <div class="p-3 bg-light">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong id="subtotal">Rp 0</strong>
                        </div>
                        <div class="form-group mb-2">
                            <label class="small">Diskon (Rp)</label>
                            <input type="number" name="discount" id="discount" class="form-control form-control-sm" 
                                   value="0" min="0" onchange="calculateTotal()">
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="h5">Total:</span>
                            <strong class="h5 text-success" id="total">Rp 0</strong>
                        </div>
                        
                        <!-- Payment -->
                        <div class="form-group mb-2">
                            <label>Metode Pembayaran</label>
                            <select name="payment_method" id="payment_method" class="form-control form-control-sm" required>
                                <option value="cash">Cash/Tunai</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label>Uang Diterima (Rp)</label>
                            <input type="number" name="payment" id="payment" class="form-control form-control-sm" 
                                   required min="0" step="100" onchange="calculateChange()">
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Kembalian:</span>
                            <strong class="text-success" id="change">Rp 0</strong>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="p-3 bg-light border-top">
                        <!-- Hidden inputs untuk items -->
                        <div id="hidden-items"></div>
                        
                        <button type="submit" class="btn btn-success btn-block btn-lg" onclick="prepareItems()">
                            <i class="fas fa-check-circle mr-2"></i>Proses Transaksi
                        </button>
                        <button type="button" class="btn btn-warning btn-block mt-2" onclick="savePending()">
                            <i class="fas fa-clock mr-2"></i>Simpan Pending
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let cart = [];

// Format currency
function formatCurrency(num) {
    return 'Rp ' + num.toLocaleString('id-ID');
}

// Add to cart
function addToCart(productId, productName, price, stock) {
    const existingItem = cart.find(item => item.product_id === productId);
    
    if (existingItem) {
        if (existingItem.quantity < stock) {
            existingItem.quantity++;
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Stok Habis!',
                text: 'Stok produk tidak mencukupi',
                timer: 2000
            });
            return;
        }
    } else {
        cart.push({
            product_id: productId,
            product_name: productName,
            price: price,
            quantity: 1,
            stock: stock
        });
    }
    
    renderCart();
}

// Render cart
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
                    <small>${item.product_name}</small><br>
                    <small class="text-muted">${formatCurrency(item.price)}</small>
                </td>
                <td>
                    <input type="number" name="items[${index}][quantity]" 
                           value="${item.quantity}" min="1" max="${item.stock}"
                           class="form-control form-control-sm" 
                           onchange="updateQuantity(${index}, this.value)"
                           style="width: 60px;">
                </td>
                <td><small>${formatCurrency(itemSubtotal)}</small></td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeFromCart(${index})">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    cartItems.innerHTML = html;
    document.getElementById('subtotal').textContent = formatCurrency(subtotal);
    calculateTotal();
    
    // Update hidden input
    document.getElementById('items-json').value = JSON.stringify(cart);
}

// Update quantity
function updateQuantity(index, qty) {
    cart[index].quantity = parseInt(qty);
    renderCart();
}

// Remove from cart
function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
}

// Calculate total
function calculateTotal() {
    let subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    let discount = parseInt(document.getElementById('discount').value) || 0;
    let total = subtotal - discount;
    
    document.getElementById('total').textContent = formatCurrency(total);
    calculateChange();
}

// Calculate change
function calculateChange() {
    let total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    let discount = parseInt(document.getElementById('discount').value) || 0;
    let payment = parseInt(document.getElementById('payment').value) || 0;
    let change = payment - (total - discount);
    
    document.getElementById('change').textContent = formatCurrency(Math.max(0, change));
}

// Update customer tipe
document.getElementById('customer_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const tipeCustomer = selectedOption.text.includes('grosir') ? 'grosir' : 'retail';
    document.getElementById('tipe_customer').value = tipeCustomer;
});

// Barcode scanner input
document.getElementById('barcode-input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        const searchValue = this.value.trim();
        if (searchValue) {
            searchProduct(searchValue);
            this.value = '';
        }
    }
});

// Search product
function searchProduct(searchTerm) {
    fetch(`{{ route('kasir.pos.get-product') }}?search=${searchTerm}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                addToCart(
                    data.product.id,
                    data.product.name,
                    data.product.tipe_customer === 'grosir' ? data.product.selling_price_grosir : data.product.selling_price_retail,
                    data.product.stock
                );
                document.getElementById('barcode-input').focus();
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Produk Tidak Ditemukan',
                text: searchTerm,
                timer: 2000
            });
        });
}

// Click on product card
document.querySelectorAll('.product-item').forEach(item => {
    item.addEventListener('click', function() {
        const id = this.dataset.id;
        const name = this.dataset.name;
        const price = parseFloat(this.dataset.price);
        const stock = parseInt(this.dataset.stock);
        
        addToCart(id, name, price, stock);
    });
});

// Save pending
function savePending() {
    if (cart.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Keranjang Kosong',
            timer: 2000
        });
        return;
    }

    // Implement save pending logic
    Swal.fire('Info', 'Fitur pending akan segera hadir', 'info');
}

// Prepare items sebelum submit form
function prepareItems() {
    if (cart.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Keranjang Kosong!',
            text: 'Silakan tambahkan produk terlebih dahulu',
            timer: 2000
        });
        return false;
    }
    
    const hiddenItemsContainer = document.getElementById('hidden-items');
    hiddenItemsContainer.innerHTML = '';
    
    cart.forEach((item, index) => {
        const itemDiv = document.createElement('div');
        itemDiv.innerHTML = `
            <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
            <input type="hidden" name="items[${index}][product_name]" value="${item.product_name}">
            <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
            <input type="hidden" name="items[${index}][price]" value="${item.price}">
        `;
        hiddenItemsContainer.appendChild(itemDiv);
    });
}

// SweetAlert for success/error
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 3000
    });
@endif

@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '{{ session('error') }}',
        timer: 3000
    });
@endif
</script>
@endpush
@endsection
