@extends("superadmin.layouts.app")
@section("content_title", "Data Customer")
@section("content")
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Data Customer</h4>
            <div class="d-flex justify-content-end">
                {{-- Memanggil komponen form tambah customer --}}
                <x-superadmin.customer.form-customer/>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm" id="example1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Customer</th>
                            <th>L/P</th>
                            <th>Tipe</th>
                            <th>Telepon</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="badge badge-info">{{ $item->kode_customer }}</span></td>
                                <td>{{ $item->nama_customer }}</td>
                                <td>{{ $item->jenis_kelamin ?? '-' }}</td>
                                <td>
                                    @if($item->tipe_customer == 'grosir')
                                        Grosir
                                    @else
                                        Retail
                                    @endif
                                </td>
                                <td>{{ $item->telepon ?? '-' }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <x-superadmin.customer.form-customer :kode="$item->kode_customer"/>

                                        <form action="{{ route('superadmin.customer.destroy', $item->kode_customer) }}" method="POST" class="d-inline">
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
        // SweetAlert untuk pesan sukses
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        // SweetAlert untuk pesan error
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        // SweetAlert untuk konfirmasi delete
        document.querySelectorAll('[data-confirm-delete="true"]').forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data customer yang dihapus tidak dapat dikembalikan!",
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