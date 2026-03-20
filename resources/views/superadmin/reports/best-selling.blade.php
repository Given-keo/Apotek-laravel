@extends("superadmin.layouts.app")
@section("content_title", "Produk Terlaris")
@section("content")
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Produk Terlaris (Top {{ $limit }})</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover" id="example1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Barcode</th>
                        <th>Total Terjual</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bestSellers as $index => $item)
                        <tr>
                            <td>
                                @if($index < 3)
                                    <i class="fas fa-trophy text-warning"></i>
                                @endif
                                {{ $index + 1 }}
                            </td>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->barcode ?? '-' }}</td>
                            <td><span class="badge badge-primary">{{ $item->total_sold }}</span></td>
                            <td>Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
