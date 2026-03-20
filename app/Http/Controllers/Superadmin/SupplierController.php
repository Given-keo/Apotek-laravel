<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    /**
     * Menampilkan daftar supplier
     */
    public function index()
    {
        $suppliers = Supplier::latest()->get();
        return view('superadmin.supplier.index', compact('suppliers'));
    }

    /**
     * Store atau Update data supplier
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'kontak_person' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
        ]);

        try {
            // Cek apakah ini Update (ada input id) atau Create baru
            if ($request->id) {
                // Proses UPDATE
                $supplier = Supplier::findOrFail($request->id);
                $supplier->update([
                    'nama_supplier' => $request->nama_supplier,
                    'kontak_person' => $request->kontak_person,
                    'telepon' => $request->telepon,
                    'email' => $request->email,
                    'alamat' => $request->alamat,
                ]);
                $msg = "Data supplier berhasil diperbarui!";
            } else {
                // Proses CREATE
                // Logika generate Kode: SUP-0001
                $latest = Supplier::withTrashed()->count();
                $nextNumber = str_pad($latest + 1, 4, '0', STR_PAD_LEFT);
                $kode_supplier = 'SUP-' . $nextNumber;

                Supplier::create([
                    'kode_supplier' => $kode_supplier,
                    'nama_supplier' => $request->nama_supplier,
                    'kontak_person' => $request->kontak_person,
                    'telepon' => $request->telepon,
                    'email' => $request->email,
                    'alamat' => $request->alamat,
                ]);
                $msg = "Supplier baru berhasil ditambahkan!";
            }

            return redirect()->back()->with('success', $msg);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses data: ' . $e->getMessage());
        }
    }

    /**
     * Hapus supplier
     */
    public function destroy($id)
    {
        try {
            $supplier = Supplier::findOrFail($id);
            $supplier->delete();

            return redirect()->back()->with('success', 'Supplier berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
