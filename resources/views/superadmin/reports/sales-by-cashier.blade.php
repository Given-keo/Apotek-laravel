@extends("superadmin.layouts.app")
@section("content_title", "Laporan Penjualan per Kasir")
@section("content")
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Laporan Penjualan per Kasir</h4>
    </div>
    <div class="card-body">
        <!-- Filter Form -->
        <form method="GET" action="{{ route('superadmin.reports.sales-by-cashier') }}" class="mb-4">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="cashier_id">Kasir</label>
                        <select name="cashier_id" id="cashier_id" class="form-control">
                            <option value="">Semua Kasir</option>
                            @foreach($cashiers as $cashier)
                            <option value="{{ $cashier->id }}" {{ $selectedCashier == $cashier->id ? 'selected' : '' }}>
                                {{ $cashier->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="start_date">Tanggal Mulai</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="end_date">Tanggal Akhir</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search mr-1"></i> Filter
                    </button>
                </div>
            </div>
        </form>

        <!-- Data Table -->
        <div class="table-responsive">
            <table class="table table-sm table-hover" id="example1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kasir</th>
                        <th>Total Transaksi</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($salesByCashier as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>{{ $item->total_transactions }}</td>
                            <td>Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
