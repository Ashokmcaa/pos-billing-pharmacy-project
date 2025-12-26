<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Bill;
use App\Models\BillItem;

class BillController extends Controller
{

    public function index()
    {
        // எல்லா bill records-யும் fetch பண்ணி view-க்கு அனுப்புறது
        $bills = Bill::latest()->get();
        return view('bills.index', compact('bills'));
    }

    // Show bill creation form
    // public function create()
    // {
    //     // $products = Product::where('status', 1)->get();
    //     // return view('bills.create', compact('products'));
    //     $products = \App\Models\Product::orderBy('name', 'asc')->get();
    //     return view('bills.create', compact('products'));
    // }
    public function create()
    {
        $products = \App\Models\Product::orderBy('name', 'asc')->get();
        // optional: $suppliers = \App\Models\Supplier::all();
        // dd($products);
        return view('bills.create', compact('products')); // <-- 'products' exactly
        // return view('purchases.create', compact('products','suppliers'));
    }

    // Store bill and bill items
    public function store_old(Request $request)
    {
        // $request->validate([
        //     'products' => 'required|array',
        //     'products.*.id' => 'required|exists:products,id',
        //     'products.*.quantity' => 'required|integer|min:1',
        //     'discount' => 'nullable|numeric|min:0',
        // ]);


        $subtotal = 0;
        $tax_total = 0;

        foreach ($request->products as $item) {
            $product = Product::find($item['id']);
            $amount = $product->selling_price * $item['quantity'];
            $tax = $amount * ($product->tax_rate / 100);
            $subtotal += $amount;
            $tax_total += $tax;
        }

        $bill = Bill::create([
            'bill_no' => 'B' . time(),
            'bill_date' => now(),
            'subtotal' => $subtotal,
            'discount' => $request->discount ?? 0,
            'tax' => $tax_total,
            'total' => $subtotal - ($request->discount ?? 0) + $tax_total,
        ]);

        foreach ($request->products as $item) {
            $product = Product::find($item['id']);
            BillItem::create([
                'bill_id' => $bill->id,
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->selling_price,
                'tax' => $product->selling_price * $item['quantity'] * ($product->tax_rate / 100),
                'total' => $product->selling_price * $item['quantity'] + ($product->selling_price * $item['quantity'] * ($product->tax_rate / 100)),
            ]);
        }


        return redirect()->route('bills.show', $bill->id)->with('success', 'Bill generated successfully!');
    }
    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'bill_no' => 'required|string|unique:bills,bill_no',
            'date' => 'required|date',
            'customer_name' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        $subtotal = 0;
        $tax_total = 0;

        // Calculate totals
        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            $amount = $item['price'] * $item['qty'];
            $tax = $amount * ($product->tax_rate / 100);
            $subtotal += $amount;
            $tax_total += $tax;
        }

        // Create the bill
        $bill = Bill::create([
            'bill_no' => $request->bill_no,
            'bill_date' => $request->date,
            'customer_name' => $request->customer_name,
            'subtotal' => $subtotal,
            'discount' => $request->discount ?? 0,
            'tax' => $tax_total,
            'total' => $subtotal - ($request->discount ?? 0) + $tax_total,
        ]);

        // Create bill items
        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            $amount = $item['price'] * $item['qty'];
            $tax = $amount * ($product->tax_rate / 100);

            BillItem::create([
                'bill_id' => $bill->id,
                'product_id' => $product->id,
                'quantity' => $item['qty'],
                'price' => $item['price'],
                'tax' => $tax,
                'total' => $amount + $tax,
            ]);
        }

        return redirect()->route('bills.show', $bill->id)->with('success', 'Bill created successfully!');
    }

    // Show bill details
    public function show($id)
    {
        $bill = Bill::with('items.product')->findOrFail($id);
        return view('bills.show', compact('bill'));
    }
}
