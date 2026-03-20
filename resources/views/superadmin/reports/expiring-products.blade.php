@extends("superadmin.layouts.app")
@section("content_title", "Produk Hampir Kadaluarsa")
@section("content")
<div class="card">
    <div class="card-header bg-warning text-white">
        <h4 class="card-title"><i class="fas fa-clock mr-2"></i>Produk Hampir Kadaluarsa</h4>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <form method="GET" action="{{ route('superadmin.reports.expiring-products') }}" class="form-inline">
                <label class="mr-2">Tampilkan produk yang kadaluarsa dalam:</label>
                <select name="days" class="form-control mr-2" onchange="this.form.submit()">
                    <option value="7" {{ $days == 7 ? 'selected' : '' }}>7 Hari</option>
                    <option value="15" {{ $days == 15 ? 'selected' : '' }}>15 Hari</option>
                    <option value="30" {{ $days == 30 ? 'selected' : '' }}>30 Hari</option>
                    <option value="60" {{ $days == 60 ? 'selected' : '' }}>60 Hari</option>
                    <option value="90" {{ $days == 90 ? 'selected' : '' }}>90 Hari</option>
                </select>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover" id="example1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Barcode</th>
                        <th>Stok</th>
                        <th>Tanggal Kadaluarsa</th>
                        <th>Sisa Hari</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($expiring as $index => $item)
                        @php
                            $daysUntilExpiry = $item->expiry_date->diffInDays(now());
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->barcode ?? '-' }}</td>
                            <td>{{ $item->stock }} {{ $item->unit->name }}</td>
                            <td>
                                <span class="{{ $daysUntilExpiry < 7 ? 'text-danger font-weight-bold' : 'text-warning' }}">
                                    {{ $item->expiry_date->format('d/m/Y') }}
                                </span>
                            </td>
                            <td>
                                <span class="{{ $daysUntilExpiry < 7 ? 'text-danger font-weight-bold' : '' }}">
                                    {{ $daysUntilExpiry }} hari
                                </span>
                            </td>
                            <td>
                                @if($daysUntilExpiry <= 7)
                                    <span class="badge badge-danger">Segera</span>
                                @elseif($daysUntilExpiry <= 30)
                                    <span class="badge badge-warning">Perhatian</span>
                                @else
                                    <span class="badge badge-info">Waspada</span>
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
