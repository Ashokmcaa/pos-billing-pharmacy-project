<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Purchase;
use App\Models\Batch;
use App\Models\Product;


class DashboardController extends Controller
{
    public function __construct()
    {
        // உங்களுக்கு auth வேண்டும் என்றால் uncomment செய்யவும்
        // $this->middleware('auth');
    }

    /**
     * Show dashboard with key metrics.
     */
    public function index(Request $request)
    {

        // cache key per minute to reduce DB load, adjust ttl as needed
        $cacheKey = 'dashboard.metrics.' . now()->format('YmdHi');

        $metrics = Cache::remember($cacheKey, 60, function () {
            $today = Carbon::now()->startOfDay();
            $tomorrow = (clone $today)->endOfDay();

            // Today's sales summary
            $todaySales = Sale::whereBetween('created_at', [$today, $tomorrow])
                ->selectRaw('COUNT(*) as invoices, COALESCE(SUM(total_amount),0) as total_sales, COALESCE(SUM(paid_amount),0) as total_paid')
                ->first();

            // Month to date
            $mStart = Carbon::now()->startOfMonth();
            $mEnd = Carbon::now()->endOfMonth();
            $monthSales = Sale::whereBetween('created_at', [$mStart, $mEnd])
                ->selectRaw('COUNT(*) as invoices, COALESCE(SUM(total_amount),0) as total_sales')
                ->first();

            // Total Products, Total Batches
            $totalProducts = Product::count();
            $totalBatches = Batch::count();

            // Low stock (product-level using batch sums)
            $lowStockProducts = Product::withCount(['batches as available_stock' => function ($q) {
                $q->select(DB::raw('COALESCE(SUM(quantity),0)'));
            }])->having('available_stock', '<=', DB::raw('COALESCE(min_stock,0)'))
                ->orderBy('available_stock', 'asc')
                ->limit(10)
                ->get(['id', 'name', 'min_stock']);

            // Soon-to-expire batches (e.g., within next 90 days)
            $soon = Carbon::now()->addDays(90);
            $expiringBatches = Batch::whereNotNull('expiry_date')
                ->where('expiry_date', '<=', $soon)
                ->where('quantity', '>', 0)
                ->orderBy('expiry_date', 'asc')
                ->limit(10)
                ->get(['id', 'product_id', 'batch_no', 'expiry_date', 'quantity']);

            // Recent sales & purchases
            $recentSales = Sale::with('items.product')->orderBy('created_at', 'desc')->limit(8)->get(['id', 'invoice_no', 'total_amount', 'created_at']);
            $recentPurchases = Purchase::with('items.product')->orderBy('created_at', 'desc')->limit(8)->get(['id', 'invoice_no', 'total', 'created_at']);

            // Top selling products (30 days)
            $since = Carbon::now()->subDays(30);
            $topProducts = SaleItem::select('product_id', DB::raw('SUM(quantity) as qty_sold'), DB::raw('SUM(amount) as total_amount'))
                ->whereHas('sale', function ($q) use ($since) {
                    $q->where('created_at', '>=', $since);
                })
                ->groupBy('product_id')
                ->orderByDesc('qty_sold')
                ->limit(8)
                ->get()
                ->map(function ($row) {
                    $p = Product::find($row->product_id);
                    return [
                        'product_id' => $row->product_id,
                        'name' => $p ? $p->name : 'Deleted product',
                        'qty_sold' => (int)$row->qty_sold,
                        'total_amount' => (float)$row->total_amount,
                    ];
                });

            return [
                'today' => [
                    'invoices' => (int)$todaySales->invoices,
                    'total_sales' => (float)$todaySales->total_sales,
                    'total_paid' => (float)$todaySales->total_paid,
                ],
                'month' => [
                    'invoices' => (int)$monthSales->invoices,
                    'total_sales' => (float)$monthSales->total_sales,
                ],
                'total_products' => $totalProducts,
                'total_batches' => $totalBatches,
                'low_stock_products' => $lowStockProducts,
                'expiring_batches' => $expiringBatches,
                'recent_sales' => $recentSales,
                'recent_purchases' => $recentPurchases,
                'top_products' => $topProducts,
            ];
        });

        // pass metrics to view
        return view('dashboard.index', compact('metrics'));
    }
}
