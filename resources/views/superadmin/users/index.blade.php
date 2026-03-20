@extends("superadmin.layouts.app")

@section("content_title", "Data Admin")

@section("content")
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Data Users</h4>
            <div class="d-flex justify-content-end mb-2">
                <x-superadmin.users.form-users/>
            </div>
        </div>
        <div class="card-body">
            <x-superadmin.alert :error="$errors->any()"/>
            
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped" id="example1">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th width="15%">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $index => $user)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $user->name }}</td> <td>{{ $user->email }}</td> <td>
                                    @if($user->role == 'superadmin')
                                        <span class="badge bg-danger">Super Admin</span>
                                    @elseif($user->role == 'admin')
                                        <span class="badge bg-warning text-dark">Admin</span>
                                    @else
                                        <span class="badge bg-success">Kasir</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <x-superadmin.users.form-users 
                                            :id="$user->id" 
                                            :name="$user->name" 
                                            :email="$user->email" 
                                            :role="$user->role" 
                                        />
                                        
                                        <a href="{{ route('superadmin.users.destroy', $user->id) }}" data-confirm-delete="true" class="text-light btn btn-sm btn-danger mx-1" title="Hapus User">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div> 
        </div>
    </div>
@endsection