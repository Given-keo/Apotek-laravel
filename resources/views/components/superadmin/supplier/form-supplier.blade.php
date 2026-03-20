@props(['kode' => null])

@php
    // Ambil data jika dalam mode edit
    $supplier = null;
    if ($kode) {
        $supplier = \App\Models\Supplier::find($kode);
    }

    // ID unik untuk modal (menghapus karakter '-' agar aman di HTML ID)
    $cleanId = $kode ? str_replace('-', '', $kode) : '';
@endphp

<div>
    <button type="button" class="btn {{ $kode ? 'btn-warning btn-sm' : 'btn-primary btn-sm' }}" data-toggle="modal" data-target="#formSupplier{{ $cleanId }}">
        @if($kode)
            <i class="fas fa-edit text-light"></i>
        @else
            <i class="fas fa-plus"></i> Tambah Supplier
        @endif
    </button>

    <div class="modal fade" id="formSupplier{{ $cleanId }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form action="{{ route('superadmin.supplier.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="id" value="{{ $kode }}">

                    <div class="modal-header">
                        <h5 class="modal-title font-weight-bold">
                            {{ $kode ? 'Edit Data Supplier: ' . $kode : 'Tambah Supplier Baru' }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body text-left">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="nama_supplier{{ $cleanId }}">Nama Supplier <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_supplier" id="nama_supplier{{ $cleanId }}"
                                           class="form-control" placeholder="Masukkan nama supplier" required
                                           value="{{ old('nama_supplier', $supplier?->nama_supplier ?? '') }}">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="kontak_person{{ $cleanId }}">Kontak Person</label>
                                    <input type="text" name="kontak_person" id="kontak_person{{ $cleanId }}"
                                           class="form-control" placeholder="Nama kontak person"
                                           value="{{ old('kontak_person', $supplier?->kontak_person ?? '') }}">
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
                                               value="{{ old('telepon', $supplier?->telepon ?? '') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email{{ $cleanId }}">Email</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        </div>
                                        <input type="email" name="email" id="email{{ $cleanId }}"
                                               class="form-control" placeholder="email@example.com"
                                               value="{{ old('email', $supplier?->email ?? '') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="alamat{{ $cleanId }}">Alamat Lengkap</label>
                            <textarea name="alamat" id="alamat{{ $cleanId }}" rows="3"
                                      class="form-control" placeholder="Jl. Raya No. XX...">{{ old('alamat', $supplier?->alamat ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer bg-light shadow-sm mt-3">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> {{ $kode ? 'Simpan Perubahan' : 'Simpan Supplier' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
