@extends("superadmin.layouts.app")
@section("content_title", "Detail Pembelian")
@section("content")
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-file-invoice mr-2"></i>{{ $purchase->purchase_number }}</h5>
                <a href="{{ route('superadmin.purchase.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <!-- Purchase Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="150">Supplier</td>
                                <td>: <strong>{{ $purchase->supplier->nama_supplier }}</strong></td>
                            </tr>
                            <tr>
                                <td>Kontak Person</td>
                                <td>: {{ $purchase->supplier->kontak_person ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td>Telepon</td>
                                <td>: {{ $purchase->supplier->telepon ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="150">No. Purchase</td>
                                <td>: <strong>{{ $purchase->purchase_number }}</strong></td>
                            </tr>
                            <tr>
                                <td>Tanggal</td>
                                <td>: {{ $purchase->transaction_date->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td>Dibuat Oleh</td>
                                <td>: {{ $purchase->user->name }}</td>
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
                                <th>Harga Beli</th>
                                <th>Subtotal</th>
                                <th>Batch</th>
                                <th>Exp Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($purchase->purchaseDetails as $index => $detail)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $detail->product_name }}</strong>
                                    <br><small class="text-muted">{{ $detail->barcode ?? '-' }}</small>
                                </td>
                                <td>{{ $detail->quantity }}</td>
                                <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                <td>{{ $detail->batch_number ?? '-' }}</td>
                                <td>
                                    @if($detail->expiry_date)
                                        <span class="{{ $detail->expiry_date < now() ? 'text-danger' : '' }}">
                                            {{ $detail->expiry_date->format('d/m/Y') }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-right"><strong>Subtotal:</strong></td>
                                <td colspan="3">Rp {{ number_format($purchase->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @if($purchase->discount > 0)
                            <tr>
                                <td colspan="4" class="text-right"><strong>Diskon:</strong></td>
                                <td colspan="3">- Rp {{ number_format($purchase->discount, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            <tr class="bg-success text-white">
                                <td colspan="4" class="text-right"><strong>TOTAL:</strong></td>
                                <td colspan="3"><strong>Rp {{ number_format($purchase->total, 0, ',', '.') }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Payment Info -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Informasi Pembayaran</h6>
                                <table class="table table-sm">
                                    <tr>
                                        <td width="150">Metode</td>
                                        <td>: <strong>{{ strtoupper($purchase->payment_method) }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Status</td>
                                        <td>: 
                                            @if($purchase->payment_status == 'paid')
                                                <span class="badge badge-success">Lunas</span>
                                            @elseif($purchase->payment_status == 'partial')
                                                <span class="badge badge-warning">Tempo</span>
                                            @else
                                                <span class="badge badge-danger">Belum Lunas</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Total Dibayar</td>
                                        <td>: Rp {{ number_format($purchase->paid_amount, 0, ',', '.') }}</td>
                                    </tr>
                                    @if($purchase->payment_status != 'paid')
                                    <tr>
                                        <td>Sisa</td>
                                        <td>: <strong class="text-danger">Rp {{ number_format($purchase->total - $purchase->paid_amount, 0, ',', '.') }}</strong></td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                    @if($purchase->notes)
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Catatan</h6>
                                <p class="mb-0">{{ $purchase->notes }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
