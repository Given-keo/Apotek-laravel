@extends("superadmin.layouts.app")
@section("content_title", "Laporan Data Customer")
@section("content")
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Laporan Data Customer</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover" id="example1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Customer</th>
                        <th>Tipe</th>
                        <th>Telepon</th>
                        <th>Total Transaksi</th>
                        <th>Total Belanja</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="badge badge-info">{{ $item->kode_customer }}</span></td>
                            <td>{{ $item->nama_customer }}</td>
                            <td>
                                @if($item->tipe_customer == 'grosir')
                                    <span class="badge badge-warning">Grosir</span>
                                @else
                                    <span class="badge badge-success">Retail</span>
                                @endif
                            </td>
                            <td>{{ $item->telepon ?? '-' }}</td>
                            <td>{{ $item->total_transactions }}</td>
                            <td>Rp {{ number_format($item->total_belanja, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
