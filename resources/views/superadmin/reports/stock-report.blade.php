@extends("superadmin.layouts.app")
@section("content_title", "Laporan Stok Barang")
@section("content")
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Laporan Stok Barang</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover" id="example1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Barcode</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Min Stok</th>
                        <th>Status</th>
                        <th>Exp Date</th>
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
                                @if($item->stock <= $item->min_stock)
                                    <span class="text-danger font-weight-bold">{{ $item->stock }} {{ $item->unit->name }}</span>
                                @else
                                    <span class="text-success">{{ $item->stock }} {{ $item->unit->name }}</span>
                                @endif
                            </td>
                            <td>{{ $item->min_stock }}</td>
                            <td>
                                @if($item->stock <= $item->min_stock)
                                    <span class="badge badge-danger">Menipis</span>
                                @elseif($item->stock <= 10)
                                    <span class="badge badge-warning">Rendah</span>
                                @else
                                    <span class="badge badge-success">Aman</span>
                                @endif
                            </td>
                            <td>
                                @if($item->expiry_date)
                                    @if($item->expiry_date < now())
                                        <span class="text-danger font-weight-bold">{{ $item->expiry_date->format('d/m/Y') }}</span>
                                    @elseif($item->expiry_date < now()->addDays(30))
                                        <span class="text-warning">{{ $item->expiry_date->format('d/m/Y') }}</span>
                                    @else
                                        {{ $item->expiry_date->format('d/m/Y') }}
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
