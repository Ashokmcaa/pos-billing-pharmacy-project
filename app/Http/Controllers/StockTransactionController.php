<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockTransaction;
use App\Models\Product;
use App\Models\ProductBatch;
use Illuminate\Support\Facades\DB;

class StockTransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display list of stock transactions
     */
    public function index(Request $request)
    {
        $productId = $request->get('product_id');
        $batchNo = $request->get('batch_no');
        $type = $request->get('type'); // IN or OUT
        $from = $request->get('from');
        $to = $request->get('to');

        $transactions = StockTransaction::with(['product', 'batch'])
            ->when($productId, fn($query) => $query->where('product_id', $productId))
            ->when($batchNo, fn($query) => $query->whereHas('batch', fn($q) => $q->where('batch_no', $batchNo)))
            ->when($type, fn($query) => $query->where('type', $type))
            ->when($from, fn($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to, fn($query) => $query->whereDate('created_at', '<=', $to))
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        $products = Product::orderBy('name')->get();

        return view('stock_transactions.index', compact('transactions', 'products', 'productId', 'batchNo', 'type', 'from', 'to'));
    }

    /**
     * Show details of a single transaction
     */
    public function show(StockTransaction $stockTransaction)
    {
        $stockTransaction->load(['product', 'batch']);
        return view('stock_transactions.show', compact('stockTransaction'));
    }
}
