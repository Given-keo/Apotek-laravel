@extends("superadmin.layouts.app")
@section("content_title", "Stock Opname")
@section("content")
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Stock Opname</h4>
            <div class="d-flex justify-content-end">
                <a href="{{ route('superadmin.stock-opname.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Stock Opname
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover" id="example1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. OP</th>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Stok Sebelum</th>
                            <th>Stok Setelah</th>
                            <th>Selisih</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stockOpnames as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="badge badge-info">{{ $item->opname_number }}</span></td>
                                <td>{{ $item->opname_date->format('d/m/Y') }}</td>
                                <td>{{ $item->product->name }}</td>
                                <td>{{ $item->stock_before }}</td>
                                <td>{{ $item->stock_after }}</td>
                                <td>
                                    @if($item->adjustment > 0)
                                        <span class="text-success">+{{ $item->adjustment }}</span>
                                    @elseif($item->adjustment < 0)
                                        <span class="text-danger">{{ $item->adjustment }}</span>
                                    @else
                                        <span class="text-muted">0</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->adjustment_type == 'gain')
                                        <span class="badge badge-success">Tambah Stok</span>
                                    @elseif($item->adjustment_type == 'loss')
                                        <span class="badge badge-danger">Kurang Stok</span>
                                    @else
                                        <span class="badge badge-secondary">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif
    </script>
    @endpush
@endsection
