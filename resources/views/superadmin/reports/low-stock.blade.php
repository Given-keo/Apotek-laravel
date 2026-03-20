@extends("superadmin.layouts.app")
@section("content_title", "Laporan Stok Terkecil")
@section("content")
<div class="card">
    <div class="card-header bg-warning text-white">
        <h4 class="card-title"><i class="fas fa-exclamation-triangle mr-2"></i>Laporan Stok Terkecil</h4>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-info-circle mr-2"></i>
            Menampilkan produk dengan stok di bawah atau sama dengan stok minimum, serta stok ≤ 10.
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover" id="example1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Barcode</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Stok Saat Ini</th>
                        <th>Min Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->barcode ?? '-' }}</td>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->category->nama_kategori ?? '-' }}</td>
                            <td>
                                <span class="badge badge-danger">{{ $item->stock }} {{ $item->unit->name }}</span>
                            </td>
                            <td>{{ $item->min_stock }}</td>
                            <td>
                                <span class="badge badge-danger">Perlu Restock</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
