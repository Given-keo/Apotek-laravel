<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PurchaseController extends Controller
{
    /**
     * Halaman daftar pembelian
     */
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'user'])->latest()->get();
        return view('superadmin.purchase.index', compact('purchases'));
    }

    /**
     * Form tambah pembelian
     */
    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();
        
        return view('superadmin.purchase.create', compact('suppliers', 'products'));
    }

    /**
     * Simpan transaksi pembelian
     */
    public function store(Request $request)
    {
        // Debug - uncomment untuk testing
        // dd($request->all());
        
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'transaction_date' => 'required|date',
            'items' => 'required|array|min:1',
            'payment_method' => 'required|in:cash,transfer,credit',
            'payment_status' => 'required|in:paid,unpaid,partial',
            'paid_amount' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Generate purchase number
            $date = Carbon::now()->format('Ymd');
            $lastPurchase = Purchase::whereDate('created_at', today())
                ->orderBy('id', 'desc')
                ->first();
            $nextNumber = $lastPurchase ? intval(substr($lastPurchase->purchase_number, -4)) + 1 : 1;
            $purchaseNumber = 'PO-' . $date . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            // Hitung total dari items
            $subtotal = 0;
            $items = $request->items;
            
            // Jika items adalah JSON string, decode dulu
            if (is_string($items)) {
                $items = json_decode($items, true);
            }
            
            foreach ($items as $item) {
                $price = isset($item['price']) ? floatval($item['price']) : 0;
                $qty = isset($item['quantity']) ? intval($item['quantity']) : 0;
                $subtotal += $price * $qty;
            }

            $discount = $request->discount ?? 0;
            $total = $subtotal - $discount;

            // Simpan purchase
            $purchase = Purchase::create([
                'purchase_number' => $purchaseNumber,
                'transaction_date' => $request->transaction_date,
                'supplier_id' => $request->supplier_id,
                'user_id' => auth()->id(),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_status,
                'paid_amount' => $request->paid_amount ?? ($request->payment_status == 'paid' ? $total : 0),
                'notes' => $request->notes,
            ]);

            // Simpan purchase details dan update stok produk
            foreach ($items as $item) {
                $productId = $item['product_id'] ?? null;
                if (!$productId) continue;
                
                $product = Product::findOrFail($productId);

                // Update stok produk (tambah stok)
                $quantity = isset($item['quantity']) ? intval($item['quantity']) : 0;
                $product->increment('stock', $quantity);

                // Update harga beli jika ada perubahan
                $price = isset($item['price']) ? floatval($item['price']) : 0;
                if ($price != $product->purchase_price) {
                    $product->update(['purchase_price' => $price]);
                }

                // Simpan detail
                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'barcode' => $product->barcode,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $price * $quantity,
                    'batch_number' => $item['batch_number'] ?? null,
                    'expiry_date' => $item['expiry_date'] ?? null,
                ]);
            }

            DB::commit();

            return redirect()->route('superadmin.purchase.index')
                ->with('success', 'Pembelian berhasil disimpan! Stok produk telah ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Purchase error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memproses pembelian: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Detail pembelian
     */
    public function show($id)
    {
        $purchase = Purchase::with(['purchaseDetails.product', 'supplier', 'user'])->findOrFail($id);
        
        return view('superadmin.purchase.show', compact('purchase'));
    }

    /**
     * Hapus pembelian
     */
    public function destroy($id)
    {
        try {
            $purchase = Purchase::findOrFail($id);
            
            // Kurangi stok produk kembali
            foreach ($purchase->purchaseDetails as $detail) {
                $product = Product::find($detail->product_id);
                if ($product) {
                    $product->decrement('stock', $detail->quantity);
                }
            }
            
            $purchase->delete();
            
            return redirect()->back()->with('success', 'Pembelian berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
