@props(['id' => null, 'categories' => [], 'units' => []])

@php
    $product = $id ? \App\Models\Product::find($id) : null;
    
    if(empty($categories)) {
        $categories = $attributes->get('categories', []);
    }
    if(empty($units)) {
        $units = $attributes->get('units', []);
    }
    
    if(is_string($categories)) {
        $categories = json_decode($categories, true) ?? \App\Models\Kategori::all();
    }
    if(is_string($units)) {
        $units = json_decode($units, true) ?? \App\Models\Satuan::all();
    }

    if(empty($categories)) {
        $categories = \App\Models\Kategori::all();
    }
    if(empty($units)) {
        $units = \App\Models\Satuan::all();
    }
@endphp

<div>
    <button type="button" class="btn {{ $id ? 'btn-warning btn-sm' : 'btn-primary btn-sm' }}" data-toggle="modal" data-target="#formProduct{{ $id ?? '' }}">
        @if($id)
            <i class="fas fa-edit text-light"></i>
        @else
            <i class="fas fa-plus"></i> Tambah Produk
        @endif
    </button>

    <div class="modal fade" id="formProduct{{ $id ?? '' }}">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('superadmin.product.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $id }}">
                
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $id ? 'Edit Produk' : 'Tambah Produk Baru' }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group text-left">
                                    <label>Nama Produk <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
                                </div>
                                <div class="form-group text-left">
                                    <label>Barcode (Opsional)</label>
                                    <input type="text" name="barcode" class="form-control" value="{{ old('barcode', $product->barcode ?? '') }}">
                                </div>
                                <div class="form-group text-left">
                                    <label>Kategori <span class="text-danger">*</span></label>
                                    <select name="category_id" class="form-control" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ (old('category_id', $product->category_id ?? '') == $cat->id) ? 'selected' : '' }}>
                                                {{ $cat->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group text-left">
                                    <label>Satuan <span class="text-danger">*</span></label>
                                    <select name="unit_id" class="form-control" required>
                                        <option value="">-- Pilih Satuan --</option>
                                        @foreach($units as $u)
                                            <option value="{{ $u->id }}" {{ (old('unit_id', $product->unit_id ?? '') == $u->id) ? 'selected' : '' }}>
                                                {{ $u->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group text-left">
                                    <label>No. Batch</label>
                                    <input type="text" name="batch_number" class="form-control" value="{{ old('batch_number', $product->batch_number ?? '') }}">
                                </div>
                                <div class="form-group text-left">
                                    <label>Tanggal Kadaluarsa <span class="text-danger">*</span></label>
                                    <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date', isset($product->expiry_date) ? $product->expiry_date->format('Y-m-d') : '') }}" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group text-left">
                                    <label>Stok Saat Ini <span class="text-danger">*</span></label>
                                    <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? 0) }}" required>
                                </div>
                                <div class="form-group text-left">
                                    <label>Minimal Stok <span class="text-danger">*</span></label>
                                    <input type="number" name="min_stock" class="form-control" value="{{ old('min_stock', $product->min_stock ?? 5) }}" required>
                                </div>
                                <hr>
                                <div class="form-group text-left">
                                    <label>Harga Beli (Modal) <span class="text-danger">*</span></label>
                                    <input type="number" name="purchase_price" class="form-control" value="{{ old('purchase_price', $product->purchase_price ?? 0) }}" required>
                                </div>
                                <div class="form-group text-left">
                                    <label>Harga Jual Retail <span class="text-danger">*</span></label>
                                    <input type="number" name="selling_price_retail" class="form-control" value="{{ old('selling_price_retail', $product->selling_price_retail ?? 0) }}" required>
                                </div>
                                <div class="form-group text-left">
                                    <label>Harga Jual Grosir <span class="text-danger">*</span></label>
                                    <input type="number" name="selling_price_grosir" class="form-control" value="{{ old('selling_price_grosir', $product->selling_price_grosir ?? 0) }}" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group text-left">
                            <label>Keterangan / Deskripsi Produk</label>
                            <textarea name="description" rows="3" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
                        </div>
                    </div>
                    
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Data Produk</button>
                    </div>
                </div> 
            </form> 
        </div>
    </div>
</div>