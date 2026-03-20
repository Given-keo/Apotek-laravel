@extends("superadmin.layouts.app")
@section("content_title", "Produk Kadaluarsa")
@section("content")
<div class="card">
    <div class="card-header bg-danger text-white">
        <h4 class="card-title"><i class="fas fa-exclamation-triangle mr-2"></i>Produk Kadaluarsa</h4>
    </div>
    <div class="card-body">
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle mr-2"></i>
            Produk yang sudah kadaluarsa harus segera ditarik dari peredaran dan dimusnahkan.
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover" id="example1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Barcode</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Tanggal Kadaluarsa</th>
                        <th>Sudah Kadaluarsa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($expired as $index => $item)
                        @php
                            $daysSinceExpiry = $item->expiry_date->diffInDays(now(), false);
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->barcode ?? '-' }}</td>
                            <td>{{ $item->category->nama_kategori ?? '-' }}</td>
                            <td>
                                <span class="badge badge-danger">{{ $item->stock }} {{ $item->unit->name }}</span>
                            </td>
                            <td>
                                <span class="text-danger font-weight-bold">
                                    {{ $item->expiry_date->format('d/m/Y') }}
                                </span>
                            </td>
                            <td>
                                <span class="text-danger font-weight-bold">
                                    {{ abs($daysSinceExpiry) }} hari
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('superadmin.stock-opname.create') }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-trash-restore mr-1"></i> Stock Opname
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
