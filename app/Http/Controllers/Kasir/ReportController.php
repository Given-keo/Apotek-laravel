<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Laporan penjualan pribadi kasir
     */
    public function mySales(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');
        
        // Transaksi oleh kasir ini
        $sales = Sale::with(['customer'])
            ->where('user_id', auth()->id())
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->latest()
            ->get();
        
        $totalRevenue = $sales->sum('total');
        $totalTransactions = $sales->count();
        $totalItems = SaleDetail::whereIn('sale_id', $sales->pluck('id'))->sum('quantity');
        
        return view('kasir.reports.my-sales', compact('sales', 'startDate', 'endDate', 'totalRevenue', 'totalTransactions', 'totalItems'));
    }

    /**
     * Detail transaksi / Struk
     */
    public function showReceipt($id)
    {
        $sale = Sale::with(['saleDetails', 'customer', 'user'])->findOrFail($id);
        
        // Pastikan hanya transaksi kasir ini yang bisa dilihat
        if ($sale->user_id != auth()->id()) {
            abort(403, 'Unauthorized access');
        }
        
        return view('kasir.reports.receipt-detail', compact('sale'));
    }
}
