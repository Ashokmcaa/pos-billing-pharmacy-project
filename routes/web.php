<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleItemController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\LoginController; // if using custom auth
use App\Http\Controllers\CustomerController; // optional
use App\Http\Controllers\CategoryController; // optional
use App\Http\Controllers\BillController;

use App\Http\Controllers\PaymentController;

use App\Http\Controllers\BrandController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\POSController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Full set of routes for POS / Inventory system.
| Put controllers & methods referenced here in app/Http/Controllers.
| Protect routes with 'auth' middleware (you can use Laravel Breeze / Jetstream / UI).
|
*/

// Public home / landing (can be replaced with auth redirect)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Auth routes (if using laravel/ui or Breeze, ensure scaffolding installed).
// If you use Laravel Breeze / Jetstream, those packages register their own routes.
// For classic auth scaffolding:
Auth::routes(); // comment/remove if you use custom auth scaffolding

// Grouped routes behind auth middleware
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ===== Products =====
    // resource routes (index, create, store, show, edit, update, destroy)
    Route::resource('products', ProductController::class);

    // Extra product routes (ajax)
    Route::get('products/search/ajax', [ProductController::class, 'ajaxSearch'])->name('products.search.ajax');
    Route::get('products/sku/{sku}', [ProductController::class, 'findBySku'])->name('products.findBySku'); // lookup by SKU
    Route::post('products/bulk-import', [ProductController::class, 'bulkImport'])->name('products.bulkImport');

    // ===== Categories (optional) =====
    // Route::resource('categories', CategoryController::class)->except(['show']);

    // ===== Suppliers =====
    Route::resource('suppliers', SupplierController::class);

    // ===== Purchases =====
    Route::get('purchase', [PurchaseController::class, 'index'])->name('purchase.index');
    Route::get('purchase/create', [PurchaseController::class, 'create'])->name('purchase.create');
    Route::post('purchase', [PurchaseController::class, 'store'])->name('purchase.store');
    Route::get('purchase/{purchase}', [PurchaseController::class, 'show'])->name('purchase.show');
    Route::delete('purchase/{purchase}', [PurchaseController::class, 'destroy'])->name('purchase.destroy');

    // Purchase: receive / cancel
    Route::post('purchase/{purchase}/receive', [PurchaseController::class, 'receive'])->name('purchase.receive');
    Route::post('purchase/{purchase}/cancel', [PurchaseController::class, 'cancel'])->name('purchase.cancel');

    // ===== Sales (POS) =====
    // POS screen
    Route::get('sales/pos', [SaleController::class, 'pos'])->name('sales.pos');


    Route::get('/pos', [SaleController::class, 'pos'])->name('sales.pos');
    Route::post('/pos/store', [SaleController::class, 'storePos'])->name('sales.pos.store');


    // pos billing added gst added
    Route::get('/posbilling', [SaleController::class, 'posbilling'])->name('sales.posbilling');


    // save sale
    Route::post('sales', [SaleController::class, 'store'])->name('sales.store');
    // sales resource for reports/admin
    Route::get('sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('sales/create', [SaleController::class, 'create'])->name('sales.create'); // optional non-POS create
    Route::get('sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
    Route::delete('sales/{sale}', [SaleController::class, 'destroy'])->name('sales.destroy');

    // Quick actions (hold/resume/print)
    Route::post('sales/hold', [SaleController::class, 'hold'])->name('sales.hold'); // save draft
    Route::post('sales/resume/{id}', [SaleController::class, 'resume'])->name('sales.resume'); // resume hold
    Route::get('sales/{sale}/print', [SaleController::class, 'print'])->name('sales.print');

    // ===== Sale Items (if separate controller needed) =====
    Route::resource('sale-items', SaleItemController::class)->only(['update', 'destroy']);

    // ===== Stock & Stock Transactions =====
    // Stock overview
    Route::get('stock', [StockController::class, 'index'])->name('stock.index'); // simple stock list
    Route::get('stock/report', [ReportController::class, 'stockReport'])->name('stock.report'); // reports/stock.blade
    // view transactions by product / batch
    Route::get('stock/transactions', [StockTransactionController::class, 'index'])->name('stock.transactions');
    Route::get('stock/transactions/{transaction}', [StockTransactionController::class, 'show'])->name('stock.transactions.show');
    // API endpoint for transaction list (json)
    Route::get('stock/transactions/json', [StockTransactionController::class, 'json'])->name('stock.transactions.json');

    // Reconciliation / adjustments
    Route::get('stock/adjustments/create', [StockController::class, 'adjustCreate'])->name('stock.adjust.create');
    Route::post('stock/adjustments', [StockController::class, 'adjustStore'])->name('stock.adjust.store');

    // ===== Reports =====
    // Route::prefix('reports')->name('reports.')->group(function () {
    //     Route::get('sales', [ReportController::class, 'sales'])->name('sales');
    //     Route::get('sales/daily', [ReportController::class, 'salesDaily'])->name('sales.daily');
    //     Route::get('stock', [ReportController::class, 'stockReport'])->name('stock'); // same as stock.report
    //     Route::get('profit', [ReportController::class, 'profit'])->name('profit');
    //     // export endpoints
    //     Route::get('sales/export/csv', [ReportController::class, 'exportSalesCsv'])->name('sales.export.csv');
    //     Route::get('stock/export/csv', [ReportController::class, 'exportStockCsv'])->name('stock.export.csv');
    // });

    // ===== Customers (optional) =====
    Route::resource('customers', CustomerController::class);

    // ===== Settings & Users (Admin) =====
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [\App\Http\Controllers\SettingController::class, 'index'])->name('index');
        Route::post('/store', [\App\Http\Controllers\SettingController::class, 'store'])->name('store');
    });

    // ===== AJAX / API helpers used by frontend =====
    Route::get('products/search', [ProductController::class, 'apiSearch'])->name('products.search'); // returns JSON
    Route::get('products/{id}', [ProductController::class, 'apiShow'])->name('products.show');
    Route::post('stock/check', [StockController::class, 'checkStock'])->name('stock.check'); // post {product_id,batch_id}
    Route::post('sales/calc', [SaleController::class, 'calcPreview'])->name('sales.calc'); // optionally compute totals server-side

});

// Optionally, an unauthenticated route for status/health or webhook endpoints
Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

// If you use an API routes file, register API specific endpoints in routes/api.php

// Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::middleware(['auth'])->group(function () {
    Route::resource('brands', BrandController::class);
});


Route::get('/bills/create', [BillController::class, 'create'])->name('bills.create');
Route::post('bills', [BillController::class, 'store'])->name('bills.store');
Route::get('bills/{id}', [BillController::class, 'show'])->name('bills.show');
Route::get('/bills', [BillController::class, 'index'])->name('bills.index');


Route::get('/product/barcode/{barcode}', [ProductController::class, 'fetchByBarcode']);

Route::resource('purchases', PurchaseController::class);

Route::get('sales/{sale}/edit', [SaleController::class, 'edit'])->name('sales.edit');



Route::prefix('batches')->group(function () {
    Route::get('/', [BatchController::class, 'index'])->name('batches.index');           // List all batches
    Route::get('/create', [BatchController::class, 'create'])->name('batches.create');   // Show create batch form
    Route::post('/store', [BatchController::class, 'store'])->name('batches.store');     // Store batch
    Route::get('/{id}/edit', [BatchController::class, 'edit'])->name('batches.edit');    // Edit batch
    Route::put('/{id}', [BatchController::class, 'update'])->name('batches.update');     // Update batch
    Route::delete('/{id}', [BatchController::class, 'destroy'])->name('batches.destroy'); // Delete batch
});

// --- Purchases ---
Route::resource('purchases', PurchaseController::class);

// --- Sales / POS ---
Route::get('pos', [SaleController::class, 'pos'])->name('pos');  // POS page
Route::post('pos/store', [SaleController::class, 'storePos'])->name('pos.store');

Route::post('/sales/pos/store', [SaleController::class, 'store'])->name('sales.pos.store');

Route::get('batches/{id}', [BatchController::class, 'show'])->name('batches.show');

Route::get('/dashboard/low-stock', [DashboardController::class, 'lowStockDashboard'])->name('dashboard.low_stock');



Route::middleware('auth:sanctum')->group(function () {
    Route::post('/sales/{sale}/pay', [PaymentController::class, 'paySale']);
});

// webhook (no auth typically; verify signature inside controller)
Route::post('/payments/webhook', [PaymentController::class, 'gatewayWebhook']);
Route::get('/sales/{sale}/pay', [SaleController::class, 'showPaymentForm'])->name('sales.pay');

Route::put('/sales/{sale}', [SaleController::class, 'update'])->name('sales.update');
Route::resource('sales', SaleController::class);

// Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
// Route::post('/pos/sale', [POSController::class, 'store'])->name('sales.pos.store');
// Route::get('/pos/sale/{id}/receipt', [POSController::class, 'show'])->name('pos.receipt');

// Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
// Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);


Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');



// Route::prefix('reports')->name('reports.')->group(function () {
//     Route::get('/', [ReportController::class, 'index'])->name('index');
//     Route::get('sales', [ReportController::class, 'sales'])->name('sales');
//     Route::get('sales/daily', [ReportController::class, 'salesDaily'])->name('sales.daily');
//     Route::get('stock', [ReportController::class, 'stockReport'])->name('stock');
//     Route::get('profit', [ReportController::class, 'profit'])->name('profit');
//     // export endpoints
//     Route::get('sales/export/csv', [ReportController::class, 'exportSalesCsv'])->name('sales.export.csv');
//     Route::get('stock/export/csv', [ReportController::class, 'exportStockCsv'])->name('stock.export.csv');
// });

Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('sales', [ReportController::class, 'sales'])->name('sales');
    Route::get('sales/daily', [ReportController::class, 'salesDaily'])->name('sales.daily');
    Route::get('stock', [ReportController::class, 'stockReport'])->name('stock');
    Route::get('profit', [ReportController::class, 'profit'])->name('profit');
    // export endpoints
    Route::get('sales/export/csv', [ReportController::class, 'exportSalesCsv'])->name('sales.export.csv');
    Route::get('stock/export/csv', [ReportController::class, 'exportStockCsv'])->name('stock.export.csv');
});

// Reports Routes
Route::prefix('reports')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');
    Route::get('/purchases', [ReportController::class, 'purchases'])->name('reports.purchases');
    Route::get('/customers', [ReportController::class, 'customers'])->name('reports.customers');
    Route::get('/financial', [ReportController::class, 'financial'])->name('reports.financial');
});

// Customer Routes
Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');

// Sales Routes
Route::get('/sales/pos', [SaleController::class, 'pos'])->name('sales.pos');
Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');

// User Management
// Route::get('/users', [UserController::class, 'index'])->name('users.index');

Route::resource('customers', CustomerController::class);

// Option 2: Add a specific search route
Route::get('customers/search', [CustomerController::class, 'search'])->name('customers.search');

// Option 3: Using resource with additional routes


// Option 4: Using prefix and name
Route::prefix('customers')->name('customers.')->group(function () {
    Route::get('/search', [CustomerController::class, 'search'])->name('search');
    Route::get('/', [CustomerController::class, 'index'])->name('index');
    Route::get('/create', [CustomerController::class, 'create'])->name('create');
    Route::post('/', [CustomerController::class, 'store'])->name('store');
    Route::get('/{customer}', [CustomerController::class, 'show'])->name('show');
    Route::get('/{customer}/edit', [CustomerController::class, 'edit'])->name('edit');
    Route::put('/{customer}', [CustomerController::class, 'update'])->name('update');
    Route::delete('/{customer}', [CustomerController::class, 'destroy'])->name('destroy');
});

Route::resource('products', ProductController::class);

// Bulk action routes
Route::prefix('products')->name('products.')->group(function () {
    Route::post('/bulk-actions', [ProductController::class, 'bulkActions'])->name('bulk.actions');
    Route::post('/bulk-delete', [ProductController::class, 'bulkDelete'])->name('bulk.delete');
    Route::post('/bulk-status', [ProductController::class, 'bulkStatus'])->name('bulk.status');
    Route::get('/export', [ProductController::class, 'export'])->name('export');
});

// Or a single bulk route (choose one approach)
Route::post('products/bulk-actions', [ProductController::class, 'bulkActions'])->name('products.bulk');

Route::resource('sales', SaleController::class);

// Additional routes if needed
Route::get('sales/{sale}/payment', [SaleController::class, 'showPaymentForm'])->name('sales.payment');
Route::post('sales/{sale}/payment', [SaleController::class, 'processPayment'])->name('sales.payment.process');
