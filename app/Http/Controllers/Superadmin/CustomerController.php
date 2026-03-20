<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Menampilkan daftar customer
     */
    public function index()
    {
        $customers = Customer::latest()->get();
        return view('superadmin.customer.index', compact('customers'));
    }

    /**
     * Store atau Update data customer
     */
    public function store(Request $request)
    {
        // Debug - hapus setelah testing
        // dd($request->all());
        
        $request->validate([
            'nama_customer' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|in:L,P',
            'telepon'       => 'nullable|string|max:20',
            'alamat'        => 'nullable|string',
            'tipe_customer' => 'required|in:retail,grosir',
        ], [
            'nama_customer.required' => 'Nama customer wajib diisi',
            'tipe_customer.required' => 'Tipe customer wajib dipilih',
            'tipe_customer.in' => 'Tipe customer harus retail atau grosir',
        ]);

        try {
            // Cek apakah ini Update (ada input id) atau Create baru
            if ($request->id) {
                // Proses UPDATE (menggunakan kode_customer sebagai primary key di Model)
                $customer = Customer::findOrFail($request->id);
                $customer->update([
                    'nama_customer' => $request->nama_customer,
                    'jenis_kelamin' => $request->jenis_kelamin,
                    'telepon'       => $request->telepon,
                    'alamat'        => $request->alamat,
                    'tipe_customer' => $request->tipe_customer,
                ]);
                $msg = "Data customer berhasil diperbarui!";
            } else {
                // Proses CREATE
                // Logika generate Kode: CUST-0001
                $latest = Customer::withTrashed()->count();
                $nextNumber = str_pad($latest + 1, 4, '0', STR_PAD_LEFT);
                $kode_customer = 'CUST-' . $nextNumber;

                Customer::create([
                    'kode_customer' => $kode_customer,
                    'nama_customer' => $request->nama_customer,
                    'jenis_kelamin' => $request->jenis_kelamin,
                    'telepon'       => $request->telepon,
                    'alamat'        => $request->alamat,
                    'tipe_customer' => $request->tipe_customer,
                    'total_belanja' => 0,
                ]);
                $msg = "Customer baru berhasil ditambahkan!";
            }

            return redirect()->back()->with('success', $msg);
        } catch (\Exception $e) {
            \Log::error('Customer store error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memproses data: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Hapus customer
     */
    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->back()->with('success', 'Customer berhasil dihapus.');
    }
}