@props(['kode' => null])

@php
    // Ambil data jika dalam mode edit
    $customer = null;
    if ($kode) {
        $customer = \App\Models\Customer::where('kode_customer', $kode)->first();
    }

    // ID unik untuk modal (menghapus karakter '-' agar aman di HTML ID)
    $cleanId = $kode ? str_replace('-', '', $kode) : '';
    
    // Deteksi route berdasarkan role user
    $userRole = auth()->user()->role ?? 'superadmin';
    $routeStore = $userRole === 'kasir' ? 'kasir.customer.store' : 'superadmin.customer.store';
@endphp

<div>
    <button type="button" class="btn {{ $kode ? 'btn-warning btn-sm' : 'btn-primary btn-sm' }}" data-toggle="modal" data-target="#formCustomer{{ $cleanId }}">
        @if($kode)
            <i class="fas fa-edit text-light"></i>
        @else
            <i class="fas fa-plus"></i> Tambah Customer
        @endif
    </button>

    <div class="modal fade" id="formCustomer{{ $cleanId }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form action="{{ route($routeStore) }}" method="POST">
                    @csrf

                    <input type="hidden" name="id" value="{{ $kode }}">

                    <div class="modal-header">
                        <h5 class="modal-title font-weight-bold">
                            {{ $kode ? 'Edit Data Customer: ' . $kode : 'Tambah Customer Baru' }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body text-left">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="nama_customer{{ $cleanId }}">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_customer" id="nama_customer{{ $cleanId }}"
                                           class="form-control" placeholder="Masukkan nama pelanggan" required
                                           value="{{ old('nama_customer', $customer?->nama_customer ?? '') }}">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tipe_customer{{ $cleanId }}">Tipe Customer</label>
                                    <select name="tipe_customer" id="tipe_customer{{ $cleanId }}" class="form-control" required>
                                        <option value="retail" {{ (old('tipe_customer', $customer?->tipe_customer ?? '') == 'retail') ? 'selected' : '' }}>Retail</option>
                                        <option value="grosir" {{ (old('tipe_customer', $customer?->tipe_customer ?? '') == 'grosir') ? 'selected' : '' }}>Grosir</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="telepon{{ $cleanId }}">No. Telepon / WA</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        </div>
                                        <input type="text" name="telepon" id="telepon{{ $cleanId }}"
                                               class="form-control" placeholder="0812xxxxxxxx"
                                               value="{{ old('telepon', $customer?->telepon ?? '') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="d-block font-weight-bold">Jenis Kelamin</label>
                                    <div class="d-flex align-items-center mt-2">
                                        <div class="custom-control custom-radio mr-4">
                                            <input class="custom-control-input" type="radio" name="jenis_kelamin"
                                                   id="jkL{{ $cleanId }}" value="L"
                                                   {{ (old('jenis_kelamin', $customer?->jenis_kelamin ?? '') == 'L') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="jkL{{ $cleanId }}" style="cursor: pointer;">Laki-laki</label>
                                        </div>
                                        <div class="custom-control custom-radio">
                                            <input class="custom-control-input" type="radio" name="jenis_kelamin"
                                                   id="jkP{{ $cleanId }}" value="P"
                                                   {{ (old('jenis_kelamin', $customer?->jenis_kelamin ?? '') == 'P') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="jkP{{ $cleanId }}" style="cursor: pointer;">Perempuan</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="alamat{{ $cleanId }}">Alamat Lengkap</label>
                            <textarea name="alamat" id="alamat{{ $cleanId }}" rows="3"
                                      class="form-control" placeholder="Jl. Raya No. XX...">{{ old('alamat', $customer?->alamat ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer bg-light shadow-sm mt-3">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> {{ $kode ? 'Simpan Perubahan' : 'Simpan Customer' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>