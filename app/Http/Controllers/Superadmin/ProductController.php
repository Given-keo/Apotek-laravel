<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Kategori;
use App\Models\Satuan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'unit'])->latest()->get();

        $categories = Kategori::all();
        $units = Satuan::all();

        return view("superadmin.product.index", compact("products", "categories", "units"));
    }

    public function store(Request $request)
    {
        // Debug - hapus setelah testing
        // dd($request->all());
        
        $id = $request->id;

        $request->validate([
            "category_id"          => "required|exists:kategoris,id",
            "unit_id"              => "required|exists:satuans,id",
            "barcode"              => "nullable|unique:products,barcode," . ($id ?? 'NULL'),
            "name"                 => "required|min:3|max:255",
            "batch_number"         => "nullable|max:100",
            "expiry_date"          => "required|date",
            "stock"                => "required|integer|min:0",
            "min_stock"            => "required|integer|min:0",
            "purchase_price"       => "required|numeric|min:0",
            "selling_price_retail" => "required|numeric|min:0",
            "selling_price_grosir" => "required|numeric|min:0",
            "description"          => "nullable|string",
        ], [
            "name.required" => "Nama produk harus diisi",
            "name.min" => "Nama produk minimal 3 karakter",
            "expiry_date.required" => "Tanggal kadaluarsa wajib diisi",
            "category_id.required" => "Pilih kategori terlebih dahulu",
            "category_id.exists" => "Kategori tidak valid",
            "unit_id.required" => "Pilih satuan terlebih dahulu",
            "unit_id.exists" => "Satuan tidak valid",
            "stock.required" => "Stok harus diisi",
            "stock.integer" => "Stok harus berupa angka",
            "min_stock.required" => "Minimal stok harus diisi",
            "purchase_price.required" => "Harga beli harus diisi",
            "selling_price_retail.required" => "Harga jual retail harus diisi",
            "selling_price_grosir.required" => "Harga jual grosir harus diisi",
        ]);

        try {
            $data = [
                "category_id"          => $request->category_id,
                "unit_id"              => $request->unit_id,
                "barcode"              => $request->barcode,
                "name"                 => $request->name,
                "slug"                 => Str::slug($request->name) . '-' . Str::random(5),
                "batch_number"         => $request->batch_number,
                "expiry_date"          => $request->expiry_date,
                "stock"                => (int) $request->stock,
                "min_stock"            => (int) $request->min_stock,
                "purchase_price"       => (float) $request->purchase_price,
                "selling_price_retail" => (float) $request->selling_price_retail,
                "selling_price_grosir" => (float) $request->selling_price_grosir,
                "description"          => $request->description,
            ];

            if ($id) {
                // Update
                $product = Product::findOrFail($id);
                $product->update($data);
                $msg = "Data produk berhasil diperbarui!";
            } else {
                // Create
                Product::create($data);
                $msg = "Produk baru berhasil ditambahkan!";
            }

            return redirect()->route('superadmin.product.index')->with('success', $msg);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses data: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(String $id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->delete();

            return redirect()->back()->with('success', 'Data produk berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}