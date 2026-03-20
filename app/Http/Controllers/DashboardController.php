<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Kategori;
use App\Models\User;

class DashboardController extends Controller
{

    public function redirectBasedOnRole()
    {
        $userRole = Auth::user()->role;

        if ($userRole === 'superadmin') {
            return redirect()->route('superadmin.dashboard');
        } elseif ($userRole === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($userRole === 'kasir') {
            return redirect()->route('kasir.dashboard');
        }

        Auth::logout();
        return redirect('/')->withErrors(['Level akses tidak dikenali.']);
    }

    public function superAdminDashboard()
    {
        // Total barang terjual (dari sale_details)
        $total_terjual = SaleDetail::sum('quantity');
        
        // Jumlah produk
        $jumlah_produk = Product::count();
        
        // Jumlah customer
        $jumlah_customer = Customer::count();
        
        // Jumlah invoice/transaksi (hari ini)
        $jumlah_transaksi_hari_ini = Sale::whereDate('transaction_date', today())->count();
        $jumlah_transaksi = Sale::count();
        
        // Produk terlaris (top 5)
        $produk_terlaris = DB::table('sale_details')
            ->select('product_id', 'product_name', DB::raw('SUM(quantity) as total_terjual'))
            ->groupBy('product_id', 'product_name')
            ->orderBy('total_terjual', 'desc')
            ->limit(5)
            ->get();
        
        // Stok barang paling sedikit (alert stok menipis)
        $stok_sedikit = Product::whereColumn('stock', '<=', 'min_stock')
            ->orWhere('stock', '<=', 10)
            ->with(['category', 'unit'])
            ->get();
        
        // Laba bersih (total - modal)
        // Hitung dari sales: (price - purchase_price) * quantity
        $laba_bersih = DB::table('sale_details')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->select(DB::raw('SUM((sale_details.price - products.purchase_price) * sale_details.quantity) as laba'))
            ->value('laba') ?? 0;
        
        // Barang hampir kadaluarsa (< 30 hari)
        $hampir_kadaluarsa = Product::whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [now(), now()->addDays(30)])
            ->with(['category', 'unit'])
            ->get();
        
        // Barang kadaluarsa
        $kadaluarsa = Product::whereNotNull('expiry_date')
            ->where('expiry_date', '<', now())
            ->with(['category', 'unit'])
            ->get();
        
        // Total penjualan hari ini (Rupiah)
        $penjualan_hari_ini = Sale::whereDate('transaction_date', today())->sum('total');
        
        // Total pembelian bulan ini
        $pembelian_bulan_ini = Purchase::whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('total');
        
        // Jumlah supplier
        $jumlah_supplier = Supplier::count();
        
        // Jumlah user
        $jumlah_user = User::count();
        
        // Kategori terbanyak
        $kategori_count = Kategori::withCount('products')->get();

        $data = compact(
            'total_terjual',
            'jumlah_produk',
            'jumlah_customer',
            'jumlah_transaksi_hari_ini',
            'jumlah_transaksi',
            'produk_terlaris',
            'stok_sedikit',
            'laba_bersih',
            'hampir_kadaluarsa',
            'kadaluarsa',
            'penjualan_hari_ini',
            'pembelian_bulan_ini',
            'jumlah_supplier',
            'jumlah_user',
            'kategori_count'
        );

        return view('superadmin.dashboard.index', compact('data'));
    }

    public function adminDashboard()
    {
        // Total barang terjual (dari sale_details)
        $total_terjual = SaleDetail::sum('quantity');
        
        // Jumlah produk
        $jumlah_produk = Product::count();
        
        // Jumlah customer
        $jumlah_customer = Customer::count();
        
        // Jumlah transaksi
        $jumlah_transaksi = Sale::count();
        
        // Produk terlaris (top 5)
        $produk_terlaris = DB::table('sale_details')
            ->select('product_id', 'product_name', DB::raw('SUM(quantity) as total_terjual'))
            ->groupBy('product_id', 'product_name')
            ->orderBy('total_terjual', 'desc')
            ->limit(5)
            ->get();
        
        // Stok barang paling sedikit (alert stok menipis)
        $stok_sedikit = Product::whereColumn('stock', '<=', 'min_stock')
            ->orWhere('stock', '<=', 10)
            ->with(['category', 'unit'])
            ->get();
        
        $data = compact(
            'total_terjual',
            'jumlah_produk',
            'jumlah_customer',
            'jumlah_transaksi',
            'produk_terlaris',
            'stok_sedikit'
        );

        return view('dashboard.admin', compact('data'));
    }

    public function kasirDashboard()
    {
        $total_terjual = SaleDetail::sum('quantity');
        $jumlah_produk = Product::count();
        $jumlah_customer = Customer::count();
        
        // Transaksi oleh kasir ini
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

        return view('dashboard.kasir', compact('data'));
    }
}