@extends("superadmin.layouts.app")
@section("content_title", "Laporan")
@section("content")
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Pusat Laporan</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Laporan Penjualan -->
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-left-primary">
                            <div class="card-body">
                                <h6 class="card-title font-weight-bold text-primary">
                                    <i class="fas fa-chart-line mr-2"></i>Laporan Penjualan
                                </h6>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <a href="{{ route('superadmin.reports.sales-period') }}" class="text-muted">
                                            <i class="fas fa-angle-right mr-1"></i>Penjualan per Periode
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="{{ route('superadmin.reports.sales-by-cashier') }}" class="text-muted">
                                            <i class="fas fa-angle-right mr-1"></i>Penjualan per Kasir
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="{{ route('superadmin.reports.sales-by-product') }}" class="text-muted">
                                            <i class="fas fa-angle-right mr-1"></i>Penjualan per Produk
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('superadmin.reports.best-selling') }}" class="text-muted">
                                            <i class="fas fa-angle-right mr-1"></i>Produk Terlaris
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Laporan Pembelian -->
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-left-success">
                            <div class="card-body">
                                <h6 class="card-title font-weight-bold text-success">
                                    <i class="fas fa-shopping-cart mr-2"></i>Laporan Pembelian
                                </h6>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <a href="{{ route('superadmin.reports.purchase-period') }}" class="text-muted">
                                            <i class="fas fa-angle-right mr-1"></i>Pembelian per Periode
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('superadmin.reports.purchase-by-supplier') }}" class="text-muted">
                                            <i class="fas fa-angle-right mr-1"></i>Pembelian per Supplier
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Laporan Stok -->
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-left-info">
                            <div class="card-body">
                                <h6 class="card-title font-weight-bold text-info">
                                    <i class="fas fa-boxes mr-2"></i>Laporan Stok
                                </h6>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <a href="{{ route('superadmin.reports.stock') }}" class="text-muted">
                                            <i class="fas fa-angle-right mr-1"></i>Stok Barang
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="{{ route('superadmin.reports.low-stock') }}" class="text-muted">
                                            <i class="fas fa-angle-right mr-1"></i>Stok Terkecil
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="{{ route('superadmin.reports.expiring-products') }}" class="text-muted">
                                            <i class="fas fa-angle-right mr-1"></i>Produk Hampir Kadaluarsa
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('superadmin.reports.expired-products') }}" class="text-muted">
                                            <i class="fas fa-angle-right mr-1"></i>Produk Kadaluarsa
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Laporan Customer -->
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-left-warning">
                            <div class="card-body">
                                <h6 class="card-title font-weight-bold text-warning">
                                    <i class="fas fa-users mr-2"></i>Laporan Customer
                                </h6>
                                <ul class="list-unstyled mb-0">
                                    <li>
                                        <a href="{{ route('superadmin.reports.customer-data') }}" class="text-muted">
                                            <i class="fas fa-angle-right mr-1"></i>Data Customer
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
