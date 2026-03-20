@props(['id' => null])

@php
    $satuan = $id ? \App\Models\Satuan::find($id) : null;
@endphp

<div>
    <button type="button" class="btn {{ $id ? 'btn-warning btn-sm' : 'btn-primary btn-sm' }}" data-toggle="modal" data-target="#formSatuan{{ $id ?? '' }}">
        @if($id)
            <i class="fas fa-edit text-light"></i>
        @else
            <i class="fas fa-plus"></i> Tambah Satuan
        @endif
    </button>

    <div class="modal fade" id="formSatuan{{ $id ?? '' }}">
        <div class="modal-dialog">
            <form action="{{ route('superadmin.satuan-barang.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $id }}">
                
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $id ? 'Form Edit Satuan' : 'Form Tambah Satuan' }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    
                    <div class="modal-body">
                        <div class="form-group text-left">
                            <label for="name{{ $id ?? '' }}">Nama Satuan <span class="text-danger">*</span></label>
                            <input type="text"
                                name="name"
                                id="name{{ $id ?? '' }}"
                                class="form-control"
                                placeholder="Contoh: Tablet, Botol, Strip, Dus, Karton"
                                value="{{ old('name', $satuan->name ?? '') }}"
                                required>
                            <small class="text-muted">Contoh: Tablet, Botol, Strip, Dus, Karton</small>
                        </div>
                    </div>
                    
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div> 
            </form> 
        </div>
    </div>
</div>