<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Dashboard reports
     */
    public function index()
    {
        return view('superadmin.reports.index');
    }

    /**
     * Laporan Penjualan per Periode
     */
    public function salesPeriod(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');
        
        $sales = Sale::with(['user', 'customer'])
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->latest()
            ->get();
        
        $totalRevenue = $sales->sum('total');
        $totalTransactions = $sales->count();
        $totalItems = SaleDetail::whereIn('sale_id', $sales->pluck('id'))->sum('quantity');
        
        return view('superadmin.reports.sales-period', compact('sales', 'startDate', 'endDate', 'totalRevenue', 'totalTransactions', 'totalItems'));
    }

    /**
     * Laporan Penjualan per Kasir
     */
    public function salesByCashier(Request $request)
    {
        $cashiers = User::where('role', 'kasir')->get();
        $selectedCashier = $request->cashier_id ?? null;
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');
        
        $query = Sale::with(['user'])
            ->whereBetween('transaction_date', [$startDate, $endDate]);
        
        if ($selectedCashier) {
            $query->where('user_id', $selectedCashier);
        }
        
        $salesByCashier = $query->select('user_id', DB::raw('COUNT(*) as total_transactions, SUM(total) as total_revenue'))
            ->groupBy('user_id')
            ->with('user')
            ->get();
        
        return view('superadmin.reports.sales-by-cashier', compact('cashiers', 'salesByCashier', 'selectedCashier', 'startDate', 'endDate'));
    }

    /**
     * Laporan Produk Terlaris
     */
    public function bestSellingProducts(Request $request)
    {
        $limit = $request->limit ?? 10;
        
        $bestSellers = DB::table('sale_details')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->select(
                'products.id',
                'products.name',
                'products.barcode',
                'products.category_id',
                DB::raw('SUM(sale_details.quantity) as total_sold'),
                DB::raw('SUM(sale_details.subtotal) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.barcode', 'products.category_id')
            ->orderBy('total_sold', 'desc')
            ->limit($limit)
            ->get();
        
        return view('superadmin.reports.best-selling', compact('bestSellers', 'limit'));
    }

    /**
     * Laporan Pembelian per Periode
     */
    public function purchasePeriod(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');
        
        $purchases = Purchase::with(['supplier', 'user'])
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->latest()
            ->get();
        
        $totalPurchase = $purchases->sum('total');
        $totalTransactions = $purchases->count();
        
        return view('superadmin.reports.purchase-period', compact('purchases', 'startDate', 'endDate', 'totalPurchase', 'totalTransactions'));
    }

    /**
     * Laporan Pembelian per Supplier
     */
    public function purchaseBySupplier(Request $request)
    {
        $suppliers = Supplier::all();
        $selectedSupplier = $request->supplier_id ?? null;
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');
        
        $query = Purchase::with(['supplier'])
            ->whereBetween('transaction_date', [$startDate, $endDate]);
        
        if ($selectedSupplier) {
            $query->where('supplier_id', $selectedSupplier);
        }
        
        $purchasesBySupplier = $query->select('supplier_id', 
                DB::raw('COUNT(*) as total_transactions'),
                DB::raw('SUM(total) as total_amount'))
            ->groupBy('supplier_id')
            ->with('supplier')
            ->get();
        
        return view('superadmin.reports.purchase-by-supplier', compact('suppliers', 'purchasesBySupplier', 'selectedSupplier', 'startDate', 'endDate'));
    }

    /**
     * Laporan Data Customer
     */
    public function customerData()
    {
        $customers = Customer::withCount(['sales as total_transactions' => function($query) {
            $query->select(DB::raw('count(*)'));
        }])
        ->get();
        
        return view('superadmin.reports.customer-data', compact('customers'));
    }

    /**
     * Laporan Stok Barang
     */
    public function stockReport()
    {
        $products = Product::with(['category', 'unit'])
            ->orderBy('name')
            ->get();
        
        return view('superadmin.reports.stock-report', compact('products'));
    }

    /**
     * Laporan Stok Terkecil
     */
    public function lowStockReport()
    {
        $products = Product::with(['category', 'unit'])
            ->whereColumn('stock', '<=', 'min_stock')
            ->orWhere('stock', '<=', 10)
            ->orderBy('stock')
            ->get();
        
        return view('superadmin.reports.low-stock', compact('products'));
    }

    /**
     * Laporan Produk Hampir Kadaluarsa
     */
    public function expiringProducts(Request $request)
    {
        $days = $request->days ?? 30;
        
        $expiring = Product::whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [now(), now()->addDays($days)])
            ->with(['category', 'unit'])
            ->orderBy('expiry_date')
            ->get();
        
        return view('superadmin.reports.expiring-products', compact('expiring', 'days'));
    }

    /**
     * Laporan Produk Kadaluarsa
     */
    public function expiredProducts()
    {
        $expired = Product::whereNotNull('expiry_date')
            ->where('expiry_date', '<', now())
            ->with(['category', 'unit'])
            ->orderBy('expiry_date')
            ->get();
        
        return view('superadmin.reports.expired-products', compact('expired'));
    }
}
