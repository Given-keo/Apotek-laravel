@extends("superadmin.layouts.app")
@section("content_title", "Pembelian Barang")
@section("content")
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Daftar Pembelian</h4>
            <div class="d-flex justify-content-end">
                <a href="{{ route('superadmin.purchase.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Pembelian
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover" id="example1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. PO</th>
                            <th>Tanggal</th>
                            <th>Supplier</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($purchases as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="badge badge-info">{{ $item->purchase_number }}</span></td>
                                <td>{{ $item->transaction_date->format('d/m/Y') }}</td>
                                <td>{{ $item->supplier->nama_supplier }}</td>
                                <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                <td>{{ strtoupper($item->payment_method) }}</td>
                                <td>
                                    @if($item->payment_status == 'paid')
                                        <span class="badge badge-success">Lunas</span>
                                    @elseif($item->payment_status == 'partial')
                                        <span class="badge badge-warning">Tempo</span>
                                    @else
                                        <span class="badge badge-danger">Belum Lunas</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="{{ route('superadmin.purchase.show', $item->id) }}"
                                           class="btn btn-sm btn-info mx-1">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('superadmin.purchase.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" data-confirm-delete="true" class="text-light btn btn-sm btn-danger mx-1">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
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

        document.querySelectorAll('[data-confirm-delete="true"]').forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Stok produk akan dikurangi kembali!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
    @endpush
@endsection
