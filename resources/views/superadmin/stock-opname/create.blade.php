@extends("superadmin.layouts.app")
@section("content_title", "Stock Opname")
@section("content")
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-clipboard-list mr-2"></i>Form Stock Opname</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('superadmin.stock-opname.store') }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label for="product_id">Produk <span class="text-danger">*</span></label>
                        <select name="product_id" id="product_id" class="form-control" required onchange="showCurrentStock()">
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}" data-stock="{{ $product->stock }}">
                                {{ $product->name }} - Stok: {{ $product->stock }} {{ $product->unit->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="opname_date">Tanggal Opname <span class="text-danger">*</span></label>
                        <input type="date" name="opname_date" id="opname_date" 
                               class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Stok Saat Ini</label>
                                <input type="number" id="stock_before" class="form-control" readonly value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stock_after">Stok Setelah Opname <span class="text-danger">*</span></label>
                                <input type="number" name="stock_after" id="stock_after" 
                                       class="form-control" required min="0" onchange="calculateAdjustment()">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Selisih Stok</label>
                        <input type="number" id="adjustment" class="form-control" readonly value="0">
                        <small class="text-muted">Positif = Tambah stok, Negatif = Kurang stok</small>
                    </div>

                    <div class="form-group">
                        <label for="reason">Alasan Penyesuaian <span class="text-danger">*</span></label>
                        <select name="reason" id="reason" class="form-control" required>
                            <option value="">-- Pilih Alasan --</option>
                            <option value="Stock take - Selisih hitung">Stock take - Selisih hitung</option>
                            <option value="Barang rusak/expired">Barang rusak/expired</option>
                            <option value="Barang hilang">Barang hilang</option>
                            <option value="Koreksi data">Koreksi data</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan Tambahan</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3" 
                                  placeholder="Catatan tambahan (opsional)..."></textarea>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-save mr-2"></i>Simpan Stock Opname
                        </button>
                        <a href="{{ route('superadmin.stock-opname.index') }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times mr-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Informasi</h5>
            </div>
            <div class="card-body">
                <h6>Panduan Stock Opname:</h6>
                <ol class="small">
                    <li>Pilih produk yang akan diopname</li>
                    <li>Hitung fisik stok di gudang/rak</li>
                    <li>Masukkan jumlah stok setelah penghitungan</li>
                    <li>Pilih alasan penyesuaian</li>
                    <li>Sistem akan otomatis menyesuaikan stok</li>
                </ol>
                <hr>
                <h6>Jenis Penyesuaian:</h6>
                <ul class="small">
                    <li><span class="text-success">(+)</span> Tambah stok: ditemukan stok lebih</li>
                    <li><span class="text-danger">(-)</span> Kurang stok: stok fisik lebih sedikit</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
function showCurrentStock() {
    const select = document.getElementById('product_id');
    const selectedOption = select.options[select.selectedIndex];
    const stock = selectedOption.dataset.stock || 0;
    
    document.getElementById('stock_before').value = stock;
    calculateAdjustment();
}

function calculateAdjustment() {
    const stockBefore = parseInt(document.getElementById('stock_before').value) || 0;
    const stockAfter = parseInt(document.getElementById('stock_after').value) || 0;
    const adjustment = stockAfter - stockBefore;
    
    document.getElementById('adjustment').value = adjustment;
}
</script>
@endpush
@endsection
