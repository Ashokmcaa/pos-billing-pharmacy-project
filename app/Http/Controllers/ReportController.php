<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Category;
use App\Models\Batch;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the main reports dashboard
     */
    public function index()
    {
        $quickStats = $this->getQuickStats();
        $salesTrend = $this->getSalesTrend();
        $topProducts = $this->getTopProducts();
        $stockAlerts = $this->getStockAlerts();
        $categoryPerformance = $this->getCategoryPerformance();

        return view('reports.index', compact(
            'quickStats',
            'salesTrend',
            'topProducts',
            'stockAlerts',
            'categoryPerformance'
        ));
    }

    /**
     * Display sales report with date filters
     */
    public function sales(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));
        $categoryId = $request->get('category');

        // Get sales data with relationships
        $query = Sale::with(['saleItems.product.category'])
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);

        if ($categoryId) {
            $query->whereHas('saleItems.product', function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        $sales = $query->orderBy('created_at', 'desc')->paginate(50);

        // Calculate summary statistics from actual data
        $summary = $this->getSalesSummary($dateFrom, $dateTo, $categoryId);
        $categories = Category::orderBy('name')->get();

        return view('reports.sales', compact(
            'sales',
            'summary',
            'categories',
            'dateFrom',
            'dateTo',
            'categoryId'
        ));
    }

    /**
     * Display daily sales report
     */
    public function salesDaily(Request $request)
    {
        $selectedDate = $request->get('selected_date', Carbon::now()->format('Y-m-d'));
        $compareDate = $request->get('compare_date');

        // Get daily sales data
        $dailySales = Sale::with(['saleItems.product'])
            ->whereDate('created_at', $selectedDate)
            ->orderBy('created_at')
            ->get();

        $compareSales = null;
        if ($compareDate) {
            $compareSales = Sale::whereDate('created_at', $compareDate)->get();
        }

        // Get hourly breakdown
        $hourlyData = $this->getHourlySalesData($selectedDate);
        $summary = $this->getDailySalesSummary($dailySales, $compareSales);

        return view('reports.sales-daily', compact(
            'dailySales',
            'summary',
            'selectedDate',
            'compareDate',
            'hourlyData'
        ));
    }

    /**
     * Display stock report
     */
    public function stockReport(Request $request)
    {
        $stockStatus = $request->get('stock_status');
        $categoryId = $request->get('category');
        $sortBy = $request->get('sort_by', 'name');

        $query = Product::with('category');

        // Apply stock status filters based on your database structure
        if ($stockStatus === 'low') {
            $query->where('stock', '<=', DB::raw('min_stock'))
                ->where('stock', '>', 0);
        } elseif ($stockStatus === 'out') {
            $query->where('stock', 0);
        } elseif ($stockStatus === 'adequate') {
            $query->where('stock', '>', DB::raw('min_stock'));
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        // Apply sorting
        switch ($sortBy) {
            case 'quantity':
                $query->orderBy('stock');
                break;
            case 'value':
                // Assuming you have cost_price field
                $query->orderByRaw('(stock * cost_price) DESC');
                break;
            default:
                $query->orderBy('name');
        }

        $products = $query->paginate(50);
        $stockSummary = $this->getStockSummary();
        $categories = Category::orderBy('name')->get();

        return view('reports.stock', compact(
            'products',
            'stockSummary',
            'categories',
            'stockStatus',
            'categoryId',
            'sortBy'
        ));
    }

    /**
     * Display profit analysis report
     */
    public function profit(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));
        $categoryId = $request->get('category');

        $profitData = $this->getProfitData($dateFrom, $dateTo, $categoryId);
        $categories = Category::orderBy('name')->get();

        return view('reports.profit', compact(
            'profitData',
            'categories',
            'dateFrom',
            'dateTo',
            'categoryId'
        ));
    }

    /**
     * Export sales report to CSV
     */
    public function exportSalesCsv(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));
        $categoryId = $request->get('category');

        $sales = Sale::with(['saleItems.product.category'])
            ->whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->orderBy('created_at', 'desc')
            ->get();

        $fileName = "sales_report_{$dateFrom}_to_{$dateTo}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $callback = function () use ($sales) {
            $file = fopen('php://output', 'w');
            fputs($file, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));

            fputcsv($file, [
                'Sale Date',
                'Invoice Number',
                'Product',
                'Category',
                'Quantity',
                'Unit Price',
                'Total Amount',
                'Payment Method'
            ]);

            foreach ($sales as $sale) {
                foreach ($sale->saleItems as $item) {
                    fputcsv($file, [
                        $sale->created_at->format('Y-m-d'),
                        $sale->invoice_no ?? $sale->id,
                        $item->product->name ?? 'N/A',
                        $item->product->category->name ?? 'N/A',
                        $item->quantity,
                        number_format($item->unit_price, 2),
                        number_format($item->quantity * $item->unit_price, 2),
                        $sale->payment_method ?? 'N/A'
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export stock report to CSV
     */
    public function exportStockCsv(Request $request)
    {
        $stockStatus = $request->get('stock_status');
        $categoryId = $request->get('category');

        $query = Product::with('category');

        if ($stockStatus === 'low') {
            $query->where('stock', '<=', DB::raw('min_stock'))
                ->where('stock', '>', 0);
        } elseif ($stockStatus === 'out') {
            $query->where('stock', 0);
        } elseif ($stockStatus === 'adequate') {
            $query->where('stock', '>', DB::raw('min_stock'));
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->orderBy('name')->get();

        $fileName = "stock_report_" . Carbon::now()->format('Y_m_d') . ".csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $callback = function () use ($products) {
            $file = fopen('php://output', 'w');
            fputs($file, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));

            fputcsv($file, [
                'Product Code',
                'Product Name',
                'Category',
                'Current Stock',
                'Min Stock Level',
                'Selling Price',
                'Status'
            ]);

            foreach ($products as $product) {
                $status = $this->getStockStatus($product->stock, $product->min_stock ?? 0);

                fputcsv($file, [
                    $product->code ?? $product->id,
                    $product->name,
                    $product->category->name ?? 'N/A',
                    $product->stock ?? 0,
                    $product->min_stock ?? 0,
                    number_format($product->selling_price, 2),
                    $status
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get quick statistics for dashboard
     */
    private function getQuickStats()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // Today's sales
        $todaySales = Sale::whereDate('created_at', $today)->sum('total_amount');
        $yesterdaySales = Sale::whereDate('created_at', $yesterday)->sum('total_amount');

        // Monthly sales
        $monthSales = Sale::whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->sum('total_amount');

        $previousMonthSales = Sale::whereMonth('created_at', $currentMonth - 1)
            ->whereYear('created_at', $currentYear)
            ->sum('total_amount');

        // Stock information based on your database
        $lowStock = Product::where('stock', '<=', DB::raw('min_stock'))
            ->where('stock', '>', 0)
            ->count();

        $outOfStock = Product::where('stock', 0)->count();
        $totalProducts = Product::count();

        // Calculate percentage changes
        $todayChange = $yesterdaySales > 0 ?
            (($todaySales - $yesterdaySales) / $yesterdaySales) * 100 : 0;

        $monthChange = $previousMonthSales > 0 ?
            (($monthSales - $previousMonthSales) / $previousMonthSales) * 100 : 0;

        // Average order value
        $avgOrderValue = Sale::whereDate('created_at', $today)->avg('total_amount') ?? 0;
        $totalOrdersToday = Sale::whereDate('created_at', $today)->count();

        return [
            'today_sales' => [
                'amount' => $todaySales,
                'change' => $todayChange,
                'trend' => $todayChange >= 0 ? 'up' : 'down'
            ],
            'month_sales' => [
                'amount' => $monthSales,
                'change' => $monthChange,
                'trend' => $monthChange >= 0 ? 'up' : 'down'
            ],
            'low_stock' => $lowStock,
            'out_of_stock' => $outOfStock,
            'total_products' => $totalProducts,
            'total_orders_today' => $totalOrdersToday,
            'average_order_value' => $avgOrderValue
        ];
    }

    /**
     * Get sales trend for the last 30 days
     */
    private function getSalesTrend()
    {
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();

        $salesTrend = Sale::whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as daily_sales'),
                DB::raw('COUNT(*) as order_count')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        // Format for chart
        $labels = [];
        $salesData = [];
        $ordersData = [];

        foreach ($salesTrend as $day) {
            $labels[] = Carbon::parse($day->date)->format('M j');
            $salesData[] = $day->daily_sales;
            $ordersData[] = $day->order_count;
        }

        return [
            'labels' => $labels,
            'sales' => $salesData,
            'orders' => $ordersData
        ];
    }

    /**
     * Get top selling products
     */
    private function getTopProducts($limit = 5)
    {
        return SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->where('sales.created_at', '>=', Carbon::now()->subDays(30))
            ->select(
                'products.name',
                'products.code',
                DB::raw('SUM(sale_items.quantity) as total_sold'),
                DB::raw('SUM(sale_items.quantity * sale_items.unit_price) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.code')
            ->orderByDesc('total_sold')
            ->limit($limit)
            ->get();
    }

    /**
     * Get stock alerts (low and out of stock items)
     */
    private function getStockAlerts($limit = 10)
    {
        return Product::with('category')
            ->where(function ($query) {
                $query->where('stock', '<=', DB::raw('min_stock'))
                    ->orWhere('stock', 0);
            })
            ->orderByRaw('CASE WHEN stock = 0 THEN 0 ELSE 1 END, stock ASC')
            ->limit($limit)
            ->get()
            ->map(function ($product) {
                $product->stock_status = $product->stock == 0 ?
                    'out_of_stock' : 'low_stock';
                return $product;
            });
    }

    /**
     * Get category performance data
     */
    private function getCategoryPerformance()
    {
        return SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('sales.created_at', '>=', Carbon::now()->subDays(30))
            ->select(
                'categories.name',
                'categories.id',
                DB::raw('SUM(sale_items.quantity) as total_sold'),
                DB::raw('SUM(sale_items.quantity * sale_items.unit_price) as total_revenue'),
                DB::raw('COUNT(DISTINCT sales.id) as order_count')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_revenue')
            ->get();
    }

    /**
     * Get sales summary statistics
     */
    private function getSalesSummary($dateFrom, $dateTo, $categoryId = null)
    {
        $query = Sale::whereBetween('created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);

        if ($categoryId) {
            $query->whereHas('saleItems.product', function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        $totalSales = $query->sum('total_amount');
        $totalOrders = $query->count();
        $averageOrder = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

        // Get top selling product
        $topProduct = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereBetween('sales.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->when($categoryId, function ($query) use ($categoryId) {
                return $query->where('products.category_id', $categoryId);
            })
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as total_quantity'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_quantity')
            ->first();

        return [
            'total_sales' => $totalSales,
            'total_orders' => $totalOrders,
            'average_order' => $averageOrder,
            'top_product' => $topProduct ? $topProduct->name . ' (' . $topProduct->total_quantity . ' units)' : 'N/A'
        ];
    }

    /**
     * Get daily sales summary with comparison
     */
    private function getDailySalesSummary($dailySales, $compareSales = null)
    {
        $todayTotal = $dailySales->sum('total_amount');
        $todayOrders = $dailySales->count();
        $todayAverage = $todayOrders > 0 ? $todayTotal / $todayOrders : 0;

        $todayProducts = $dailySales->sum(function ($sale) {
            return $sale->saleItems->sum('quantity');
        });

        $comparison = [];
        if ($compareSales) {
            $compareTotal = $compareSales->sum('total_amount');
            $compareOrders = $compareSales->count();
            $compareAverage = $compareOrders > 0 ? $compareTotal / $compareOrders : 0;
            $compareProducts = $compareSales->sum(function ($sale) {
                return $sale->saleItems->sum('quantity');
            });

            $comparison = [
                'total_change' => $compareTotal > 0 ? (($todayTotal - $compareTotal) / $compareTotal) * 100 : 0,
                'orders_change' => $compareOrders > 0 ? (($todayOrders - $compareOrders) / $compareOrders) * 100 : 0,
                'average_change' => $compareAverage > 0 ? (($todayAverage - $compareAverage) / $compareAverage) * 100 : 0,
                'products_change' => $compareProducts > 0 ? (($todayProducts - $compareProducts) / $compareProducts) * 100 : 0,
            ];
        }

        return [
            'today_total' => $todayTotal,
            'today_orders' => $todayOrders,
            'today_average' => $todayAverage,
            'today_products' => $todayProducts,
            'comparison' => $comparison
        ];
    }

    /**
     * Get hourly sales data for a specific date
     */
    private function getHourlySalesData($date)
    {
        return Sale::whereDate('created_at', $date)
            ->select(
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('SUM(total_amount) as total_sales'),
                DB::raw('COUNT(*) as order_count')
            )
            ->groupBy(DB::raw('HOUR(created_at)'))
            ->orderBy('hour')
            ->get()
            ->keyBy('hour');
    }

    /**
     * Get stock summary statistics
     */
    private function getStockSummary()
    {
        $totalProducts = Product::count();
        $lowStockItems = Product::where('stock', '<=', DB::raw('min_stock'))
            ->where('stock', '>', 0)
            ->count();
        $outOfStock = Product::where('stock', 0)->count();

        // Calculate total inventory value if you have cost_price field
        $totalValue = Product::sum(DB::raw('stock * cost_price'));

        return [
            'total_products' => $totalProducts,
            'low_stock_items' => $lowStockItems,
            'out_of_stock' => $outOfStock,
            'total_value' => $totalValue
        ];
    }

    /**
     * Get profit analysis data
     */
    private function getProfitData($dateFrom, $dateTo, $categoryId = null)
    {
        $query = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereBetween('sales.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59']);

        if ($categoryId) {
            $query->where('products.category_id', $categoryId);
        }

        $data = $query->select(
            'products.id',
            'products.name',
            'products.category_id',
            DB::raw('SUM(sale_items.quantity) as total_quantity'),
            DB::raw('SUM(sale_items.quantity * sale_items.unit_price) as total_revenue'),
            DB::raw('SUM(sale_items.quantity * products.cost_price) as total_cost')
        )
            ->groupBy('products.id', 'products.name', 'products.category_id')
            ->get();

        $totalRevenue = $data->sum('total_revenue');
        $totalCost = $data->sum('total_cost');
        $grossProfit = $totalRevenue - $totalCost;
        $profitMargin = $totalRevenue > 0 ? ($grossProfit / $totalRevenue) * 100 : 0;

        // Category-wise profit
        $categoryProfit = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->whereBetween('sales.created_at', [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'])
            ->select(
                'categories.name',
                DB::raw('SUM(sale_items.quantity * sale_items.unit_price) as revenue'),
                DB::raw('SUM(sale_items.quantity * products.cost_price) as cost')
            )
            ->groupBy('categories.id', 'categories.name')
            ->get()
            ->map(function ($item) {
                $item->profit = $item->revenue - $item->cost;
                $item->margin = $item->revenue > 0 ? ($item->profit / $item->revenue) * 100 : 0;
                return $item;
            });

        // Monthly trend (last 6 months)
        $monthlyTrend = Sale::where('created_at', '>=', Carbon::now()->subMonths(6)->startOfMonth())
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy(DB::raw('YEAR(created_at), MONTH(created_at)'))
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return [
            'products' => $data,
            'summary' => [
                'total_revenue' => $totalRevenue,
                'total_cost' => $totalCost,
                'gross_profit' => $grossProfit,
                'profit_margin' => $profitMargin
            ],
            'category_profit' => $categoryProfit,
            'monthly_trend' => $monthlyTrend
        ];
    }

    /**
     * Get stock status text
     */
    private function getStockStatus($currentStock, $minimumStock)
    {
        if ($currentStock == 0) {
            return 'Out of Stock';
        } elseif ($currentStock <= $minimumStock) {
            return 'Low Stock';
        } else {
            return 'Adequate Stock';
        }
    }
}
