<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Superadmin\CustomerController;
use App\Http\Controllers\Superadmin\KategoriController;
use App\Http\Controllers\Superadmin\ProductController;
use App\Http\Controllers\Superadmin\SatuanController;
use App\Http\Controllers\Superadmin\SupplierController;
use App\Http\Controllers\Superadmin\PurchaseController;
use App\Http\Controllers\Superadmin\StockOpnameController;
use App\Http\Controllers\Superadmin\ReportController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\Kasir\PosController;
use App\Http\Controllers\Kasir\CustomerController as KasirCustomerController;
use App\Http\Controllers\Kasir\ReportController as KasirReportController;

Route::get('/', function () {
    return view('auth.login');
})->middleware("guest");

Route::post('/login', [LoginController::class, "handleLogin"])->name("login")->middleware("guest");


Route::middleware("auth")->group(function() {
    
    Route::post('/logout', [LoginController::class, "logout"])->name("logout");

    Route::get('/dashboard', [DashboardController::class, "redirectBasedOnRole"])->name("dashboard");

    /* 1. SUPER ADMIN ROUTES */
    Route::middleware('role:superadmin')->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, "superAdminDashboard"])->name('dashboard');
        
        // Manajemen Data Master - User (Menggunakan Pola Routing Custom)
        Route::prefix("users")->as("users.")->controller(UserController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::post("/","store")->name("store");
            Route::delete("/{id}/destroy","destroy")->name("destroy");
        });

        // Manajemen kategori
        Route::prefix("kategori")->as("kategori.")->controller(KategoriController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::post("/","store")->name("store");
            Route::delete("/{id}/destroy","destroy")->name("destroy");
        });

        // manajemen satuan barang
        Route::prefix("satuan-barang")->as("satuan-barang.")->controller(SatuanController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::post("/","store")->name("store");
            Route::delete("/{id}/destroy","destroy")->name("destroy");
        });

        // manajemen product
        Route::prefix("product")->as("product.")->controller(ProductController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::post("/","store")->name("store");
            Route::delete("/{id}/destroy","destroy")->name("destroy");
        });

        // manajemen customer
        Route::prefix("customer")->as("customer.")->controller(CustomerController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::post("/","store")->name("store");
            Route::delete("/{id}/destroy","destroy")->name("destroy");
        });

        // manajemen supplier
        Route::prefix("supplier")->as("supplier.")->controller(SupplierController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::post("/","store")->name("store");
            Route::delete("/{id}/destroy","destroy")->name("destroy");
        });

        // manajemen pembelian (purchase)
        Route::prefix("purchase")->as("purchase.")->controller(PurchaseController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::get("/create","create")->name("create");
            Route::post("/","store")->name("store");
            Route::get("/{id}","show")->name("show");
            Route::delete("/{id}/destroy","destroy")->name("destroy");
        });

        // Stock Opname
        Route::prefix("stock-opname")->as("stock-opname.")->controller(StockOpnameController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::get("/create","create")->name("create");
            Route::post("/","store")->name("store");
            Route::get("/{id}","show")->name("show");
        });
        

        // Laporan
        Route::prefix('reports')->name('reports.')->controller(ReportController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            
            // Laporan Penjualan
            Route::get('/sales-period', 'salesPeriod')->name('sales-period');
            Route::get('/sales-by-cashier', 'salesByCashier')->name('sales-by-cashier');
            Route::get('/sales-by-product', 'salesByProduct')->name('sales-by-product');
            Route::get('/best-selling', 'bestSellingProducts')->name('best-selling');
            
            // Laporan Pembelian
            Route::get('/purchase-period', 'purchasePeriod')->name('purchase-period');
            Route::get('/purchase-by-supplier', 'purchaseBySupplier')->name('purchase-by-supplier');
            
            // Laporan Stok
            Route::get('/stock', 'stockReport')->name('stock');
            Route::get('/low-stock', 'lowStockReport')->name('low-stock');
            Route::get('/expiring-products', 'expiringProducts')->name('expiring-products');
            Route::get('/expired-products', 'expiredProducts')->name('expired-products');
            
            // Laporan Customer
            Route::get('/customer-data', 'customerData')->name('customer-data');
        });

        // Sistem (Backup & Restore)
        Route::prefix('system')->name('system.')->group(function () {
            // Route::get('/backup', [SystemController::class, 'backup'])->name('backup');
            // Route::post('/restore', [SystemController::class, 'restore'])->name('restore');
        });
    });

    /* 2. ADMIN ROUTES */
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, "adminDashboard"])->name('dashboard');

        // Manajemen Data Master (Tanpa User)
        Route::prefix("kategori")->as("kategori.")->controller(KategoriController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::post("/","store")->name("store");
            Route::delete("/{id}/destroy","destroy")->name("destroy");
        });

        Route::prefix("satuan-barang")->as("satuan-barang.")->controller(SatuanController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::post("/","store")->name("store");
            Route::delete("/{id}/destroy","destroy")->name("destroy");
        });

        Route::prefix("product")->as("product.")->controller(ProductController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::post("/","store")->name("store");
            Route::delete("/{id}/destroy","destroy")->name("destroy");
        });

        Route::prefix("customer")->as("customer.")->controller(CustomerController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::post("/","store")->name("store");
            Route::delete("/{id}/destroy","destroy")->name("destroy");
        });

        Route::prefix("supplier")->as("supplier.")->controller(SupplierController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::post("/","store")->name("store");
            Route::delete("/{id}/destroy","destroy")->name("destroy");
        });

        // Transaksi (Hanya Pembelian)
        Route::prefix("purchase")->as("purchase.")->controller(PurchaseController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::get("/create","create")->name("create");
            Route::post("/","store")->name("store");
            Route::get("/{id}","show")->name("show");
            Route::delete("/{id}/destroy","destroy")->name("destroy");
        });

        // Manajemen Stok
        Route::prefix("stock-opname")->as("stock-opname.")->controller(StockOpnameController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::get("/create","create")->name("create");
            Route::post("/","store")->name("store");
            Route::get("/{id}","show")->name("show");
        });

        // Laporan (Disesuaikan dengan hak akses Admin)
        Route::prefix('reports')->name('reports.')->controller(ReportController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/sales-period', 'salesPeriod')->name('sales-period');
            Route::get('/sales-by-product', 'salesByProduct')->name('sales-by-product');
            Route::get('/purchase-period', 'purchasePeriod')->name('purchase-period');
            Route::get('/purchase-by-supplier', 'purchaseBySupplier')->name('purchase-by-supplier');
            Route::get('/stock', 'stockReport')->name('stock');
            Route::get('/low-stock', 'lowStockReport')->name('low-stock');
            Route::get('/customer-data', 'customerData')->name('customer-data');
        });
    });

    /* 3. KASIR ROUTES */
    Route::middleware('role:kasir')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, "kasirDashboard"])->name('dashboard');

        // Manajemen Data - Customer (menggunakan controller kasir)
        Route::prefix("customer")->as("customer.")->controller(KasirCustomerController::class)->group(function(){
            Route::get("/","index")->name("index");
            Route::post("/","store")->name("store");
            Route::delete("/{id}/destroy","destroy")->name("destroy");
        });

        // Transaksi Penjualan (Kasir / POS)
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::get('/pos/get-product', [PosController::class, 'getProduct'])->name('pos.get-product');
        Route::post('/pos/transaction', [PosController::class, 'storeTransaction'])->name('pos.store');
        Route::get('/pos/receipt/{id}', [PosController::class, 'receipt'])->name('pos.receipt');
        Route::post('/pos/pending', [PosController::class, 'storePending'])->name('pos.pending');

        // Laporan Pribadi
        Route::get('/reports/my-sales', [KasirReportController::class, 'mySales'])->name('reports.mysales');
        Route::get('/reports/receipt/{id}', [KasirReportController::class, 'showReceipt'])->name('reports.receipt');
    });

});