@extends("superadmin.layouts.app")
@section("content_title","Data Satuan")
@section("content")
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Data Satuan</h4>
            <div class="d-flex justify-content-end">
                <x-superadmin.satuan.form-satuan/>
            </div>
        </div>
        <div class="card-body">
            <x-superadmin.alert :error="$errors->any()"/>
            <div class="table-responsive">
                <table class="table table-sm" id="example1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Satuan</th>
                            {{-- <th>Deskripsi</th> --}}
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($satuan as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->name }}</td>
                                {{-- <td>{{ $item->description ?? '-' }}</td> --}}
                                <td>
                                    <div class="d-flex align-items-center">
                                        <x-superadmin.satuan.form-satuan :id="$item->id"/>
                                        
                                        <a href="{{ route("superadmin.satuan-barang.destroy", $item->id) }}" 
                                           data-confirm-delete="true" 
                                           class="text-light btn btn-sm btn-danger mx-1">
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