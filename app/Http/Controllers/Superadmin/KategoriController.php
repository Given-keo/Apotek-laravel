<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        confirmDelete("Hapus Data", "Apakah anda yakin ingin menghapus data ini?");
        return view("superadmin.kategori.index",compact("kategori"));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $request->validate([
            "nama_kategori" => "required|unique:kategoris,nama_kategori," . $id,
            "deskripsi" => "required|min:10"
        ],
        [
            "nama_kategori.required" => "Nama kategori harus diisi",
            "nama_kategori.unique" => "Nama sudah terdaftar",
            "deskripsi.required" => "Deskripsi harus diisi",
            "deskripsi.min" => "Deskripsi minimal 10 karakter",
        ]);

        Kategori::updateOrCreate(
            ["id" => $id],
            [
                "nama_kategori" => $request->nama_kategori,
                "slug" => Str::slug($request->nama_kategori),
                "deskripsi" => $request->deskripsi,
            ]
        );

        toast()->success("Data berhasil disimpan");
        return redirect()->route("superadmin.kategori.index");
    }

    public function destroy(String $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();
        toast()->success("Data berhasil dihapus");
        return redirect()->route("superadmin.kategori.index");
    }
}
