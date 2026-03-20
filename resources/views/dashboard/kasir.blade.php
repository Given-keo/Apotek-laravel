@extends("superadmin.layouts.app")
@section("content_title", "Dashboard Kasir")

@section("content")
<div class="row">
    <!-- Statistics Cards -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-left-primary h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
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

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-left-success h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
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

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-left-info h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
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

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-left-warning h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Transaksi Saya</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $data['jumlah_transaksi'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-cash-register fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transaksi Hari Ini -->
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h6 class="m-0 font-weight-bold"><i class="fas fa-chart-line mr-2"></i>Transaksi Hari Ini</h6>
            </div>
            <div class="card-body">
                <h3 class="text-success">Rp {{ number_format($data['transaksi_hari_ini'], 0, ',', '.') }}</h3>
                <p class="text-muted">Total penjualan Anda hari ini</p>
            </div>
        </div>
    </div>

    <!-- Quick Access -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h6 class="m-0 font-weight-bold"><i class="fas fa-bolt mr-2"></i>Akses Cepat</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <a href="{{ route('kasir.pos.index') }}" class="btn btn-success btn-block btn-lg">
                            <i class="fas fa-cash-register mr-2"></i>Kasir / POS
                        </a>
                    </div>
                    <div class="col-md-6 mb-2">
                        <a href="{{ route('kasir.customer.index') }}" class="btn btn-info btn-block btn-lg">
                            <i class="fas fa-users mr-2"></i>Customer
                        </a>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('kasir.reports.mysales') }}" class="btn btn-outline-primary btn-block">
                        <i class="fas fa-file-alt mr-1"></i> Lihat Laporan Penjualan Saya
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Info -->
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6><i class="fas fa-info-circle mr-2"></i>Selamat Datang, {{ auth()->user()->name }}!</h6>
                <p class="mb-0 text-muted">Anda login sebagai <strong>Kasir</strong>. Gunakan menu Kasir/POS untuk memulai transaksi penjualan.</p>
            </div>
        </div>
    </div>
</div>
@endsection
