<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\StockOpname;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StockOpnameController extends Controller
{
    /**
     * Halaman stock opname
     */
    public function index()
    {
        $stockOpnames = StockOpname::with(['product', 'user'])->latest()->get();
        return view('superadmin.stock-opname.index', compact('stockOpnames'));
    }

    /**
     * Form stock opname
     */
    public function create()
    {
        $products = Product::all();
        return view('superadmin.stock-opname.create', compact('products'));
    }

    /**
     * Store stock opname
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'opname_date' => 'required|date',
            'stock_after' => 'required|numeric|min:0',
            'reason' => 'required|string',
        ]);

        DB::beginTransaction();
        
        try {
            $product = Product::findOrFail($request->product_id);
            $stockBefore = $product->stock;
            $stockAfter = $request->stock_after;
            $adjustment = $stockAfter - $stockBefore;
            
            // Generate opname number
            $date = Carbon::now()->format('Ymd');
            $lastOpname = StockOpname::whereDate('created_at', today())
                ->orderBy('id', 'desc')
                ->first();
            $nextNumber = $lastOpname ? intval(substr($lastOpname->opname_number, -4)) + 1 : 1;
            $opnameNumber = 'OP-' . $date . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            
            // Update product stock
            $product->update(['stock' => $stockAfter]);
            
            // Create stock opname record
            StockOpname::create([
                'opname_number' => $opnameNumber,
                'opname_date' => $request->opname_date,
                'product_id' => $request->product_id,
                'user_id' => auth()->id(),
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'adjustment' => $adjustment,
                'adjustment_type' => $adjustment > 0 ? 'gain' : ($adjustment < 0 ? 'loss' : null),
                'notes' => $request->notes,
                'reason' => $request->reason,
            ]);
            
            DB::commit();
            
            return redirect()->route('superadmin.stock-opname.index')
                ->with('success', 'Stock opname berhasil disimpan!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses stock opname: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Detail stock opname
     */
    public function show($id)
    {
        $stockOpname = StockOpname::with(['product', 'user'])->findOrFail($id);
        
        return view('superadmin.stock-opname.show', compact('stockOpname'));
    }
}
