@extends("superadmin.layouts.app")
@section("content_title","Data Produk / Obat")
@section("content")
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Daftar Produk</h4>
            <div class="d-flex justify-content-end">
                {{-- Mengirim data categories dan units ke komponen modal tambah --}}
                <x-superadmin.product.form-product :categories="$categories" :units="$units"/>
            </div>
        </div>
        <div class="card-body">
            <x-superadmin.alert :error="$errors->any()"/>
            <div class="table-responsive">
                <table class="table table-sm table-hover" id="example1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Barcode/Nama</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga (Eceran)</th>
                            <th>Kadaluarsa</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $item->name }}</strong><br>
                                    <small class="text-muted">{{ $item->barcode ?? 'No Barcode' }}</small>
                                </td>
                                <td>{{ $item->category->nama_kategori }}</td>
                                <td>
                                    {{-- Badge Warna untuk Stok --}}
                                    @if($item->stock <= $item->min_stock)
                                        <span class="badge badge-danger">{{ $item->stock }} {{ $item->unit->name }} (Menipis)</span>
                                    @else
                                        <span class="badge badge-success">{{ $item->stock }} {{ $item->unit->name }}</span>
                                    @endif
                                </td>
                                <td>Rp {{ number_format($item->selling_price_retail, 0, ',', '.') }}</td>
                                <td>
                                    {{-- Warna untuk Kadaluarsa --}}
                                    @php
                                        $isNearExpired = $item->expiry_date->isAfter(now()) && $item->expiry_date->diffInMonths(now()) < 6;
                                        $isExpired = $item->expiry_date->isPast();
                                    @endphp

                                    @if($isExpired)
                                        <span class="text-danger font-weight-bold">{{ $item->expiry_date->format('d/m/Y') }} (Expired)</span>
                                    @elseif($isNearExpired)
                                        <span class="text-warning font-weight-bold">{{ $item->expiry_date->format('d/m/Y') }}</span>
                                    @else
                                        <span>{{ $item->expiry_date->format('d/m/Y') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        {{-- Modal Edit --}}
                                        <x-superadmin.product.form-product
                                            :id="$item->id"
                                            :categories="$categories"
                                            :units="$units"
                                        />

                                        <form action="{{ route('superadmin.product.destroy', $item->id) }}" method="POST" class="d-inline">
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
                    text: "Data produk yang dihapus tidak dapat dikembalikan!",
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