<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Satuan;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function index()
    {
        $satuan = Satuan::all();
        confirmDelete("Hapus Data", "Apakah anda yakin ingin menghapus data ini?");
        
        return view("superadmin.satuan.index", compact("satuan"));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $request->validate([
            "name"        => "required|unique:satuans,name," . $id,
        ],
        [
            "name.required"    => "Nama satuan harus diisi",
            "name.unique"      => "Nama satuan sudah terdaftar",
        ]);

        Satuan::updateOrCreate(
            ["id" => $id],
            [
                "name"        => $request->name,
            ]
        );

        toast()->success("Data satuan berhasil disimpan");
        return redirect()->route("superadmin.satuan-barang.index");
    }

    public function destroy(String $id)
    {
        $satuan = Satuan::findOrFail($id);
        $satuan->delete();

        toast()->success("Data satuan berhasil dihapus");
        return redirect()->route("superadmin.satuan-barang.index");
    }
}