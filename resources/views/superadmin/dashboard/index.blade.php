@extends("superadmin.layouts.app")
@section("content_title","Dashboard")

@section("content")
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm border-left-primary">
            <div class="card-body">
                <h5>Selamat Datang, <strong class="text-capitalize">{{ auth()->user()->name }}</strong>!</h5>
                <p class="mb-0 text-muted">Berikut adalah ringkasan performa Apotek Anda secara keseluruhan.</p>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row">
    <!-- Total Penjualan Hari Ini -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-left-primary h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Penjualan Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($data['penjualan_hari_ini'], 0, ',', '.') }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-cash-register fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Transaksi -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-left-success h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Transaksi Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data['jumlah_transaksi_hari_ini'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Laba Bersih -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-left-info h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Laba Bersih</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($data['laba_bersih'], 0, ',', '.') }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Barang Terjual -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-left-warning h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Total Barang Terjual</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($data['total_terjual'], 0, ',', '.') }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-boxes fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Second Row -->
<div class="row">
    <!-- Jumlah Produk -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Jumlah Produk</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data['jumlah_produk'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-medkit fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Jumlah Customer -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Jumlah Customer</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data['jumlah_customer'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Jumlah Supplier -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Jumlah Supplier</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data['jumlah_supplier'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-truck fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Transaksi (All Time) -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Total Transaksi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data['jumlah_transaksi'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-receipt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alerts Section -->
<div class="row">
    <!-- Stok Menipis -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-warning">
                <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-exclamation-triangle mr-2"></i>Stok Menipis</h6>
            </div>
            <div class="card-body">
                @if($data['stok_sedikit']->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Stok</th>
                                    <th>Min</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data['stok_sedikit']->take(5) as $produk)
                                <tr>
                                    <td>{{ $produk->name }}</td>
                                    <td><span class="badge badge-danger">{{ $produk->stock }}</span></td>
                                    <td>{{ $produk->min_stock }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0"><i class="fas fa-check-circle text-success mr-1"></i> Semua stok aman</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Hampir Kadaluarsa -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-danger">
                <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-calendar-times mr-2"></i>Hampir Kadaluarsa (&lt; 30 Hari)</h6>
            </div>
            <div class="card-body">
                @if($data['hampir_kadaluarsa']->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Exp Date</th>
                                    <th>Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data['hampir_kadaluarsa']->take(5) as $produk)
                                <tr>
                                    <td>{{ $produk->name }}</td>
                                    <td><span class="badge badge-warning">{{ $produk->expiry_date->format('d M Y') }}</span></td>
                                    <td>{{ $produk->stock }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0"><i class="fas fa-check-circle text-success mr-1"></i> Tidak ada produk hampir kadaluarsa</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Produk Terlaris -->
<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card shadow-sm">
            <div class="card-header py-3 bg-primary">
                <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-trophy mr-2"></i>Produk Terlaris (Top 5)</h6>
            </div>
            <div class="card-body">
                @if($data['produk_terlaris']->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Produk</th>
                                    <th>Total Terjual</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data['produk_terlaris'] as $index => $item)
                                <tr>
                                    <td><span class="badge badge-{{ $index < 3 ? 'warning' : 'secondary' }}">{{ $index + 1 }}</span></td>
                                    <td>{{ $item->product_name }}</td>
                                    <td><strong>{{ $item->total_terjual }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">Belum ada data penjualan</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection