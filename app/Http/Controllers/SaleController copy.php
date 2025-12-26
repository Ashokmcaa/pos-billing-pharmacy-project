<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Batch;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\DB;

use Barryvdh\DomPDF\Facade\Pdf;


class SaleController extends Controller
{
    // Display all sales
    // public function index()
    // {

    //     $sales = Sale::orderBy('created_at', 'desc')->get();
    //     return view('sales.index', compact('sales'));
    // }

    public function index()
    {
        $sales = Sale::latest()->paginate(10); // 10 records per page
        return view('sales.index', compact('sales'));
    }

    // Show create form
    public function create()
    {
        $products = Product::where('status', 1)->get();
        return view('sales.create', compact('products'));
    }

    // Store sale






    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // Generate invoice number if not provided
            // $invoiceNo = $request->invoice_no ?? ('INV-' . now()->format('YmdHis'));
            $invoiceNo = 'INV-' . now()->format('YmdHis') . '-' . rand(100, 999);


            // Create Sale only ONCE
            $sale = Sale::create([
                'invoice_no'   => $invoiceNo,
                'total_amount' => $request->total_amount,
                'tax'          => $request->tax ?? 0,
                'discount'     => $request->discount ?? 0,
                'paid_amount'  => $request->paid_amount ?? 0,
            ]);

            // Loop Items
            foreach ($request->product_id as $i => $productId) {

                $batchId = $request->batch_id[$i] ?? null;
                $quantity = $request->quantity[$i];
                $rate     = $request->rate[$i] ?? 0;
                $amount   = $request->amount[$i] ?? ($quantity * $rate);

                // Create Sale Item
                SaleItem::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $productId,
                    'batch_id'   => $batchId,
                    'quantity'   => $quantity,
                    'rate'       => $rate,
                    'amount'     => $amount,
                ]);

                // Update Batch Stock
                if ($batchId) {
                    $batch = Batch::find($batchId);

                    if ($batch->stock < $quantity) {
                        throw new \Exception("Insufficient batch stock (#{$batch->batch_no})");
                    }

                    $batch->reduceStock($quantity);
                }

                // Update Product Stock
                $product = Product::find($productId);

                if ($product->stock < $quantity) {
                    throw new \Exception("Insufficient product stock for {$product->name}");
                }

                $product->stock -= $quantity;
                $product->save();

                // Stock Log
                StockTransaction::create([
                    'product_id' => $productId,
                    'batch_id'   => $batchId,
                    'type'       => 'sale',
                    'quantity'   => $quantity,
                    'rate'       => $rate,
                    'remarks'    => 'Sale Invoice: ' . $invoiceNo,
                ]);
            }

            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Sale created successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }



    // store  pos

    public function storePos_old(Request $request)
    {



        $request->validate([
            'product_id.*' => 'required|exists:products,id',
            'quantity.*' => 'required|numeric|min:1',
            'rate.*' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric',
        ]);

        DB::transaction(function () use ($request) {
            $invoice_no = 'POS-' . time(); // Auto invoice

            $sale = Sale::create([
                'invoice_no' => $invoice_no,
                'total_amount' => $request->total_amount,
                'tax' => $request->tax ?? 0,
                'discount' => $request->discount ?? 0,
                'paid_amount' => $request->paid_amount ?? $request->total_amount,
            ]);


            foreach ($request->product_id as $index => $productId) {
                $quantity = $request->quantity[$index];
                $rate = $request->rate[$index];
                $amount = $quantity * $rate;

                // Sale Item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'rate' => $rate,
                    'amount' => $amount,
                ]);

                // Reduce Product Stock
                $product = Product::find($productId);
                $product->stock -= $quantity;
                $product->save();

                // Stock Transaction
                StockTransaction::create([
                    'product_id' => $productId,
                    'type' => 'sale',
                    'quantity' => $quantity,
                    'rate' => $rate,
                    'remarks' => 'POS Invoice: ' . $invoice_no,
                ]);
            }
        });

        return redirect()->route('sales.pos')->with('success', 'Sale completed & stock updated.');
    }

    public function storePos(Request $request)
    {
        $request->validate([
            'product_id.*' => 'required|exists:products,id',
            'quantity.*' => 'required|numeric|min:1',
            'rate.*' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric',
        ]);

        DB::transaction(function () use ($request) {
            $invoice_no = 'POS-' . time();

            // Calculate GST amounts
            $subtotal = $request->subtotal ?? $request->total_amount;
            $cgst_rate = 2.5; // 2.5%
            $sgst_rate = 2.5; // 2.5%

            $cgst_amount = ($subtotal * $cgst_rate) / 100;
            $sgst_amount = ($subtotal * $sgst_rate) / 100;
            $total_amount = $subtotal + $cgst_amount + $sgst_amount;

            $sale = Sale::create([
                'invoice_no' => $invoice_no,
                'subtotal' => $subtotal,
                'cgst_rate' => $cgst_rate,
                'cgst_amount' => $cgst_amount,
                'sgst_rate' => $sgst_rate,
                'sgst_amount' => $sgst_amount,
                'total_amount' => $total_amount,
                'tax' => $cgst_amount + $sgst_amount,
                'discount' => $request->discount ?? 0,
                'paid_amount' => $request->paid_amount ?? $total_amount,
            ]);

            foreach ($request->product_id as $index => $productId) {
                $quantity = $request->quantity[$index];
                $rate = $request->rate[$index];
                $amount = $quantity * $rate;

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'rate' => $rate,
                    'amount' => $amount,
                ]);

                $product = Product::find($productId);
                $product->stock -= $quantity;
                $product->save();

                StockTransaction::create([
                    'product_id' => $productId,
                    'type' => 'sale',
                    'quantity' => $quantity,
                    'rate' => $rate,
                    'remarks' => 'POS Invoice: ' . $invoice_no,
                ]);
            }

            // Store sale ID in session for PDF generation
            session(['last_sale_id' => $sale->id]);
        });

        return redirect()->route('sales.pos')->with('success', 'Sale completed & stock updated.');
    }

    // store pos end
    public function generateInvoice($saleId)
    {
        $sale = Sale::with('saleItems.product')->findOrFail($saleId);

        $data = [
            'sale' => $sale,
            'company' => [
                'name' => 'Indian Retail Store',
                'address' => '123 Main Street, City, State - 560001',
                'phone' => '+91 98765 43210',
                'email' => 'info@indianretail.com',
                'gstin' => '12ABCDE1234F1Z5'
            ]
        ];

        $pdf = Pdf::loadView('sales.invoice-pdf', $data);
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('invoice-' . $sale->invoice_no . '.pdf');
    }

    public function printInvoice($saleId)
    {
        $sale = Sale::with('saleItems.product')->findOrFail($saleId);

        $data = [
            'sale' => $sale,
            'company' => [
                'name' => 'Indian Retail Store',
                'address' => '123 Main Street, City, State - 560001',
                'phone' => '+91 98765 43210',
                'email' => 'info@indianretail.com',
                'gstin' => '12ABCDE1234F1Z5'
            ]
        ];

        return view('sales.invoice-print', $data);
    }




    public function pos()
    {
        $products = Product::where('status', 1)->get(); // Active products
        return view('sales.pos', compact('products'));
    }




    // Show sale details
    public function show($id)
    {
        $sale = Sale::with('saleItems.product')->findOrFail($id);
        return view('sales.show', compact('sale'));
    }

    // Edit sale
    // public function edit($id)
    // {
    //     $sale = Sale::with('saleItems')->findOrFail($id);
    //     $products = Product::where('status', 1)->get();
    //     return view('sales.edit', compact('sale', 'products'));
    // }
    public function edit($id)
    {
        $sale = Sale::with('saleItems.product')->findOrFail($id);
        return view('sales.edit', compact('sale'));
    }

    // Update sale
    // public function update(Request $request, $id)
    // {
    //     $request->validate([
    //         'invoice_no' => 'required|unique:sales,invoice_no,' . $id,
    //         'total_amount' => 'required|numeric',
    //         'tax' => 'nullable|numeric',
    //         'discount' => 'nullable|numeric',
    //         'paid_amount' => 'nullable|numeric',
    //         'product_id.*' => 'required|exists:products,id',
    //         'quantity.*' => 'required|numeric|min:1',
    //         'rate.*' => 'required|numeric|min:0',
    //     ]);

    //     DB::transaction(function () use ($request, $id) {
    //         $sale = Sale::with('saleItems')->findOrFail($id);

    //         // Restore previous stock
    //         foreach ($sale->saleItems as $item) {
    //             $product = Product::find($item->product_id);
    //             $product->stock += $item->quantity;
    //             $product->save();
    //             $item->delete();
    //         }

    //         $sale->update([
    //             'invoice_no' => $request->invoice_no,
    //             'total_amount' => $request->total_amount,
    //             'tax' => $request->tax ?? 0,
    //             'discount' => $request->discount ?? 0,
    //             'paid_amount' => $request->paid_amount ?? 0,
    //         ]);

    //         foreach ($request->product_id as $index => $productId) {
    //             $quantity = $request->quantity[$index];
    //             $rate = $request->rate[$index];
    //             $amount = $quantity * $rate;

    //             SaleItem::create([
    //                 'sale_id' => $sale->id,
    //                 'product_id' => $productId,
    //                 'quantity' => $quantity,
    //                 'rate' => $rate,
    //                 'amount' => $amount,
    //             ]);

    //             $product = Product::find($productId);
    //             $product->stock -= $quantity;
    //             $product->save();

    //             StockTransaction::create([
    //                 'product_id' => $productId,
    //                 'type' => 'sale',
    //                 'quantity' => $quantity,
    //             ]);
    //         }
    //     });

    //     return redirect()->route('sales.index')->with('success', 'Sale updated successfully!');
    // }


    public function update(Request $request, $id)
    {
        $sale = Sale::findOrFail($id);

        // Validation
        $request->validate([
            'total_amount' => 'required|numeric',
            'tax' => 'nullable|numeric',
            'discount' => 'nullable|numeric',
            'paid_amount' => 'nullable|numeric',
            'product_id.*' => 'required|exists:products,id',
            'quantity.*' => 'required|numeric|min:1',
            'rate.*' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $sale) {

            // 1️⃣ Update Sale main fields
            $sale->update([
                'total_amount' => $request->total_amount,
                'tax' => $request->tax ?? 0,
                'discount' => $request->discount ?? 0,
                'paid_amount' => $request->paid_amount ?? 0,
            ]);

            // 2️⃣ Remove old sale items & restore stock
            if ($sale->saleItems && $sale->saleItems->count() > 0) {
                foreach ($sale->saleItems as $item) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $product->stock += $item->quantity; // Restore stock
                        $product->save();
                    }
                    $item->delete();
                }
            }

            // 3️⃣ Add updated sale items & reduce stock
            $productIds = $request->product_id ?? []; // null-safe
            $quantities = $request->quantity ?? [];
            $rates = $request->rate ?? [];

            foreach ($productIds as $index => $productId) {
                $quantity = $quantities[$index] ?? 0;
                $rate = $rates[$index] ?? 0;
                $amount = $quantity * $rate;

                // Skip if quantity or rate invalid
                if ($quantity <= 0 || $rate < 0) continue;

                // Create sale item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'rate' => $rate,
                    'amount' => $amount,
                ]);

                // Update product stock
                $product = Product::find($productId);
                if ($product) {
                    $product->stock -= $quantity; // Reduce stock
                    $product->save();
                }

                // Stock transaction log
                StockTransaction::create([
                    'product_id' => $productId,
                    'type' => 'sale',
                    'quantity' => $quantity,
                    'rate' => $rate,
                    'remarks' => 'Sale Updated Invoice: ' . $sale->invoice_no,
                ]);
            }
        });

        return redirect()->route('sales.index')->with('success', 'Sale updated successfully!');
    }


    // Delete sale
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $sale = Sale::with('saleItems')->findOrFail($id);

            foreach ($sale->saleItems as $item) {
                $product = Product::find($item->product_id);
                $product->stock += $item->quantity;
                $product->save();
                $item->delete();
            }

            $sale->delete();
        });

        return redirect()->route('sales.index')->with('success', 'Sale deleted successfully!');
    }

    public function showPaymentForm($saleId)
    {
        $sale = Sale::findOrFail($saleId);
        return view('sales.pay', compact('sale'));
    }
}
