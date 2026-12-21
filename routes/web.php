<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PublicProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// Breeze Auth Routes
require __DIR__.'/auth.php';

// PUBLIC ROUTES (no auth)
Route::get('/p/{product}', [PublicProductController::class, 'show'])->name('public.product');
Route::get('/products/{product}/qr', [ProductController::class, 'qr'])->name('products.qr');

// AUTHENTICATED ROUTES
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // POS
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos/scan', [PosController::class, 'scan'])->name('pos.scan');
    Route::patch('/pos/{id}/qty', [PosController::class, 'updateQty'])->name('pos.qty');
    Route::delete('/pos/{id}', [PosController::class, 'remove'])->name('pos.remove');
    Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
    Route::post('/pos/clear', [PosController::class, 'clear'])->name('pos.clear');

    // Products & Barcodes
    Route::get('/products/labels/print', [ProductController::class, 'printLabels'])->name('products.labels');
    Route::get('/products/labels/qr', [ProductController::class, 'printQrLabels'])->name('products.qr_labels');
    Route::get('/products/{product}/barcode', [ProductController::class, 'barcode'])->name('products.barcode');
    Route::resource('products', ProductController::class);

    // Categories
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

    // Stock Management
    Route::post('/products/{product}/sale', [StockController::class, 'sale'])->name('stock.sale');
    Route::post('/products/{product}/purchase', [StockController::class, 'purchase'])->name('stock.purchase');

    // Reports & Sales
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
    Route::get('/debts', [SalesController::class, 'debts'])->name('sales.debts');
    Route::get('/sales/{sale}', [SalesController::class, 'show'])->name('sales.show');
    Route::post('/sales/{sale}/pay', [SalesController::class, 'markPaid'])->name('sales.pay');
    Route::post('/sales/{sale}/refund', [SalesController::class, 'refund'])->name('sales.refund');

    // Scan Page
    Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
    Route::post('/scan', [ScanController::class, 'lookup'])->name('scan.lookup');

    // Stores — owner only
    Route::middleware('owner')->group(function () {
    Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');
    Route::post('/stores', [StoreController::class, 'store'])->name('stores.store');
    Route::get('/stores/{store}', [StoreController::class, 'show'])->name('stores.show'); // ← NEW
    Route::put('/stores/{store}', [StoreController::class, 'update'])->name('stores.update');
});
});