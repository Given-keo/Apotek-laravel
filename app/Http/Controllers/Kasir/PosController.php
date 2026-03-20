<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PosController extends Controller
{
    /**
     * Halaman utama POS/Kasir
     */
    public function index()
    {
        $customers = Customer::all();
        $products = Product::where('stock', '>', 0)
            ->whereNull('expiry_date')
            ->orWhere('expiry_date', '>', now())
            ->with(['category', 'unit'])
            ->get();
        
        return view('kasir.pos.index', compact('customers', 'products'));
    }

    /**
     * Get product by barcode or ID
     */
    public function getProduct(Request $request)
    {
        $search = $request->search;
        
        $product = Product::where('barcode', $search)
            ->orWhere('id', $search)
            ->orWhere('name', 'like', "%{$search}%")
            ->where('stock', '>', 0)
            ->where(function($q) {
                $q->whereNull('expiry_date')
                  ->orWhere('expiry_date', '>', now());
            })
            ->with(['category', 'unit'])
            ->first();
        
        if (!$product) {
            return response()->json(['error' => 'Produk tidak ditemukan'], 404);
        }
        
        return response()->json([
            'success' => true,
            'product' => $product
        ]);
    }

    /**
     * Simpan transaksi
     */
    public function storeTransaction(Request $request)
    {
        // Debug - uncomment untuk testing
        // dd($request->all());
        
        $request->validate([
            'customer_id' => 'required|exists:customers,kode_customer',
            'items' => 'required|array|min:1',
            'payment_method' => 'required|in:cash,transfer',
            'payment' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Generate invoice number
            $date = Carbon::now()->format('Ymd');
            $lastInvoice = Sale::whereDate('created_at', today())
                ->orderBy('id', 'desc')
                ->first();
            $nextNumber = $lastInvoice ? intval(substr($lastInvoice->invoice_number, -4)) + 1 : 1;
            $invoiceNumber = 'INV-' . $date . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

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
            $payment = $request->payment;
            $change = $payment - $total;

            if ($change < 0) {
                return redirect()->back()->with('error', 'Uang pembayaran kurang!');
            }

            // Simpan sale
            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'transaction_date' => Carbon::now()->format('Y-m-d'),
                'transaction_time' => Carbon::now()->format('H:i:s'),
                'customer_id' => $request->customer_id,
                'user_id' => auth()->id(),
                'tipe_customer' => $request->tipe_customer ?? 'retail',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'payment' => $payment,
                'change' => $change,
                'payment_method' => $request->payment_method,
                'payment_notes' => $request->payment_notes,
                'status' => 'completed',
                'notes' => $request->notes,
            ]);

            // Simpan sale details dan update stok
            foreach ($items as $item) {
                $productId = $item['product_id'] ?? null;
                if (!$productId) continue;
                
                $product = Product::findOrFail($productId);
                
                $quantity = isset($item['quantity']) ? intval($item['quantity']) : 0;
                $price = isset($item['price']) ? floatval($item['price']) : 0;

                // Update stok
                $product->decrement('stock', $quantity);

                // Simpan detail
                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'barcode' => $product->barcode,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $price * $quantity,
                    'batch_number' => $product->batch_number,
                    'expiry_date' => $product->expiry_date,
                ]);
            }

            DB::commit();

            // Redirect ke halaman cetak nota
            return redirect()->route('kasir.pos.receipt', $sale->id)
                ->with('success', 'Transaksi berhasil!');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('POS transaction error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Cetak nota
     */
    public function receipt($id)
    {
        $sale = Sale::with(['saleDetails.product', 'customer', 'user'])->findOrFail($id);
        
        return view('kasir.pos.receipt', compact('sale'));
    }

    /**
     * Transaksi pending
     */
    public function storePending(Request $request)
    {
        // Implementasi transaksi pending (simpan sementara)
        // Bisa menggunakan session atau database temporary
        return response()->json(['success' => true, 'message' => 'Transaksi disimpan sebagai pending']);
    }

    /**
     * Dashboard Kasir
     */
    public function dashboard()
    {
        $total_terjual = SaleDetail::sum('quantity');
        $jumlah_produk = Product::count();
        $jumlah_customer = Customer::count();
        $jumlah_transaksi = Sale::where('user_id', auth()->id())->count();
        
        // Transaksi hari ini oleh kasir ini
        $transaksi_hari_ini = Sale::where('user_id', auth()->id())
            ->whereDate('transaction_date', today())
            ->sum('total');
        
        $data = compact(
            'total_terjual',
            'jumlah_produk',
            'jumlah_customer',
            'jumlah_transaksi',
            'transaksi_hari_ini'
        );
        
        return view('kasir.dashboard', compact('data'));
    }
}
