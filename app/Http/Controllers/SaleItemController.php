<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SaleItem;
use App\Models\Sale;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;

class SaleItemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Only authenticated users
    }

    /**
     * Display a listing of sale items for a specific sale
     */
    public function index($sale_id)
    {
        $sale = Sale::findOrFail($sale_id);
        $items = $sale->saleItems()->with('product')->get();

        return view('sales.items.index', compact('sale', 'items'));
    }

    /**
     * Show the form for creating a new sale item
     */
    public function create($sale_id)
    {
        $sale = Sale::findOrFail($sale_id);
        $products = Product::all();

        return view('sales.items.create', compact('sale', 'products'));
    }

    /**
     * Store a newly created sale item
     */
    public function store(Request $request, $sale_id)
    {
        $sale = Sale::findOrFail($sale_id);

        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->only('product_id', 'quantity', 'price', 'discount');
        $data['total'] = ($data['price'] * $data['quantity']) - ($data['discount'] ?? 0);
        $data['sale_id'] = $sale->id;

        SaleItem::create($data);

        return redirect()->route('sales.items.index', $sale->id)
            ->with('success', 'Sale item added successfully.');
    }

    /**
     * Show the form for editing a sale item
     */
    public function edit($sale_id, $id)
    {
        $sale = Sale::findOrFail($sale_id);
        $item = SaleItem::findOrFail($id);
        $products = Product::all();

        return view('sales.items.edit', compact('sale', 'item', 'products'));
    }

    /**
     * Update the sale item
     */
    public function update(Request $request, $sale_id, $id)
    {
        $item = SaleItem::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1',
            'price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $item->update([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'discount' => $request->discount ?? 0,
            'total' => ($request->price * $request->quantity) - ($request->discount ?? 0),
        ]);

        return redirect()->route('sales.items.index', $sale_id)
            ->with('success', 'Sale item updated successfully.');
    }

    /**
     * Delete a sale item
     */
    public function destroy($sale_id, $id)
    {
        $item = SaleItem::findOrFail($id);
        $item->delete();

        return redirect()->route('sales.items.index', $sale_id)
            ->with('success', 'Sale item deleted successfully.');
    }

    /**
     * Show a sale item
     */
    public function show($sale_id, $id)
    {
        $sale = Sale::findOrFail($sale_id);
        $item = SaleItem::with('product')->findOrFail($id);

        return view('sales.items.show', compact('sale', 'item'));
    }
}
