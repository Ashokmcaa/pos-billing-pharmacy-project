<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    /**
     * Show POS page
     */
    public function index()
    {
        // Fetch all active products
        $products = Product::where('status', 1)->get();
        return view('pos', compact('products'));
    }

    /**
     * Store POS sale
     */
    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'total_amount' => 'required|numeric',
            'product_id.*' => 'required|exists:products,id',
            'quantity.*' => 'required|numeric|min:1',
            'rate.*' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, &$sale) {

            // Generate invoice number
            $invoice_no = 'INV' . date('YmdHis');

            // Create sale record
            $sale = Sale::create([
                'invoice_no' => $invoice_no,
                'total_amount' => $request->total_amount,
                // Optional: tax, discount, paid_amount fields
            ]);

            $productIds = $request->product_id ?? [];
            $quantities = $request->quantity ?? [];
            $rates = $request->rate ?? [];

            foreach ($productIds as $i => $productId) {
                $qty = floatval($quantities[$i]);
                $rate = floatval($rates[$i]);
                $amount = $qty * $rate;

                // Create sale item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $productId,
                    'quantity' => $qty,
                    'rate' => $rate,
                    'amount' => $amount,
                ]);

                // Update product stock
                $product = Product::find($productId);
                if ($product) {
                    $product->stock -= $qty;
                    $product->save();
                }
            }
        });

        // Return JSON response for AJAX call
        return response()->json([
            'success' => true,
            'sale_id' => $sale->id,
            'invoice_no' => $sale->invoice_no
        ]);
    }

    /**
     * Optional: Show Sale Details (for printing)
     */
    public function show($id)
    {
        $sale = Sale::with('saleItems.product')->findOrFail($id);
        return view('pos_receipt', compact('sale'));
    }
}
