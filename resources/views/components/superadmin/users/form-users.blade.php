@props(['id' => null, 'name' => null, 'email' => null, 'role' => null])

<div>
    <button type="button" class="btn {{ $id ? 'btn-warning btn-sm' : 'btn-primary btn-sm' }}" data-toggle="modal" data-target="#formUsers{{ $id ?? 'Baru' }}">
        @if($id)
            <i class="fas fa-edit text-light"></i>
        @else
            <i class="fas fa-plus"></i> Tambah Users
        @endif
    </button>

    <div class="modal fade" id="formUsers{{ $id ?? 'Baru' }}">
        <div class="modal-dialog">
            <form action="{{ route('superadmin.users.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $id }}">
                
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $id ? 'Form Edit Users' : 'Form Tambah Users' }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    
                    <div class="modal-body">
                        <div class="form-group my-1">
                            <label for="name_{{ $id ?? 'baru' }}">Nama</label>
                            <input type="text" name="name" id="name_{{ $id ?? 'baru' }}" class="form-control" value="{{ old('name', $name) }}" required>
                        </div>
                        
                        <div class="form-group my-1">
                            <label for="email_{{ $id ?? 'baru' }}">Email</label>
                            <input type="email" name="email" id="email_{{ $id ?? 'baru' }}" class="form-control" value="{{ old('email', $email) }}" required>
                        </div>

                        <div class="form-group my-1">
                            <label for="role_{{ $id ?? 'baru' }}">Role</label>
                            <select name="role" id="role_{{ $id ?? 'baru' }}" class="form-control" required>
                                <option value="" disabled {{ !old('role', $role) ? 'selected' : '' }}>-- Pilih Role --</option>
                                <option value="superadmin" {{ old('role', $role) == 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                                <option value="admin" {{ old('role', $role) == 'admin' ? 'selected' : '' }}>Admin Toko</option>
                                <option value="kasir" {{ old('role', $role) == 'kasir' ? 'selected' : '' }}>Kasir Utama</option>
                            </select>
                        </div>

                        <div class="form-group my-1">
                            <label for="password_{{ $id ?? 'baru' }}">Password</label>
                            <input type="password" name="password" id="password_{{ $id ?? 'baru' }}" class="form-control" {{ !$id ? 'required' : '' }}>
                            @if($id)
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                            @endif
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