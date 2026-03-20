@extends("superadmin.layouts.app")
@section("content_title", "Detail Transaksi")
@section("content")
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-receipt mr-2"></i>Detail Transaksi</h5>
                <div>
                    <button onclick="window.print()" class="btn btn-light btn-sm mr-2">
                        <i class="fas fa-print mr-1"></i> Cetak
                    </button>
                    <a href="{{ route('kasir.reports.mysales') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Transaction Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="150">No. Invoice</td>
                                <td>: <strong>{{ $sale->invoice_number }}</strong></td>
                            </tr>
                            <tr>
                                <td>Tanggal</td>
                                <td>: {{ $sale->transaction_date->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td>Waktu</td>
                                <td>: {{ $sale->transaction_time }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="150">Kasir</td>
                                <td>: {{ $sale->user->name }}</td>
                            </tr>
                            <tr>
                                <td>Customer</td>
                                <td>: {{ $sale->customer->nama_customer }}</td>
                            </tr>
                            <tr>
                                <td>Tipe</td>
                                <td>: 
                                    @if($sale->tipe_customer == 'grosir')
                                        <span class="badge badge-warning">Grosir</span>
                                    @else
                                        <span class="badge badge-success">Retail</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->saleDetails as $index => $detail)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $detail->product_name }}</strong>
                                    @if($detail->expiry_date)
                                    <br><small class="text-danger">EXP: {{ $detail->expiry_date->format('d/m/Y') }}</small>
                                    @endif
                                </td>
                                <td>{{ $detail->quantity }}</td>
                                <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-right"><strong>Subtotal:</strong></td>
                                <td>Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @if($sale->discount > 0)
                            <tr>
                                <td colspan="4" class="text-right"><strong>Diskon:</strong></td>
                                <td>- Rp {{ number_format($sale->discount, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            <tr class="bg-success text-white">
                                <td colspan="4" class="text-right"><strong>TOTAL:</strong></td>
                                <td><strong>Rp {{ number_format($sale->total, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-right">Pembayaran:</td>
                                <td>{{ strtoupper($sale->payment_method) }}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-right">Uang Diterima:</td>
                                <td>Rp {{ number_format($sale->payment, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-right">Kembalian:</td>
                                <td><strong>Rp {{ number_format($sale->change, 0, ',', '.') }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($sale->notes)
                <div class="alert alert-info mt-3">
                    <strong>Catatan:</strong> {{ $sale->notes }}
                </div>
                @endif

                <!-- Print Button -->
                <div class="text-center mt-4 no-print">
                    <button onclick="window.print()" class="btn btn-primary btn-lg">
                        <i class="fas fa-print mr-2"></i> Cetak Struk
                    </button>
                    <a href="{{ route('kasir.pos.index') }}" class="btn btn-success btn-lg ml-2">
                        <i class="fas fa-plus mr-2"></i> Transaksi Baru
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Print CSS -->
<style>
@media print {
    .sidebar, .main-header, .main-footer, .btn, .no-print {
        display: none !important;
    }
    .content-wrapper {
        margin: 0 !important;
        padding: 0 !important;
    }
    .card {
        box-shadow: none !important;
        border: none !important;
    }
    body {
        font-size: 12px;
    }
}
</style>
@endsection
