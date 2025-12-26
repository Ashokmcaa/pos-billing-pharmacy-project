<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use App\Models\Batch;
use App\Models\Product;

class BatchController extends Controller
{
    // ✅ List all batches
    // public function index()
    // {
    //     $batches = Batch::with('product')->get();
    //     return view('batches.index', compact('batches'));
    // }
    public function index()
    {
        $batches = Batch::with('product')->paginate(5);

        return view('batches.index', compact('batches'));
    }

    // ✅ Show create batch form
    public function create()
    {
        $products = Product::all();
        return view('batches.create', compact('products'));
    }

    // ✅ Store new batch
    public function store(Request $request)
    {
        $request->validate([
            'product_id'    => 'required|exists:products,id',
            'batch_no'      => 'required|string',
            'expiry_date'   => 'nullable|date',
            'stock'         => 'required|integer|min:0',
            'cost_price'    => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0'
        ]);

        Batch::create([
            'product_id'    => $request->product_id,
            'batch_no'      => $request->batch_no,
            'expiry_date'   => $request->expiry_date,
            'stock'         => $request->stock,
            'cost_price'    => $request->cost_price,
            'selling_price' => $request->selling_price,
        ]);

        return redirect()->route('batches.index')->with('success', 'Batch added successfully.');
    }

    // ✅ Show edit batch form
    public function edit($id)
    {
        $batch = Batch::findOrFail($id);
        $products = Product::all();
        return view('batches.edit', compact('batch', 'products'));
    }

    // ✅ Update batch
    public function update(Request $request, $id)
    {
        $batch = Batch::findOrFail($id);

        $request->validate([
            'product_id'    => 'required|exists:products,id',
            'batch_no'      => 'required|string',
            'expiry_date'   => 'nullable|date',
            'stock'         => 'required|integer|min:0',
            'cost_price'    => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0'
        ]);

        $batch->update([
            'product_id'    => $request->product_id,
            'batch_no'      => $request->batch_no,
            'expiry_date'   => $request->expiry_date,
            'stock'         => $request->stock,
            'cost_price'    => $request->cost_price,
            'selling_price' => $request->selling_price,
        ]);

        return redirect()->route('batches.index')->with('success', 'Batch updated successfully.');
    }

    // ✅ Delete batch
    public function destroy($id)
    {
        $batch = Batch::findOrFail($id);
        $batch->delete();
        return redirect()->route('batches.index')->with('success', 'Batch deleted successfully.');
    }

    // ✅ Optional: Get batches by product for POS dropdown (AJAX)
    public function getBatchesByProduct($productId)
    {
        $batches = Batch::where('product_id', $productId)
            ->where('stock', '>', 0)
            ->get();

        return response()->json($batches);
    }

    public function show($id)
    {
        $batch = Batch::with('product')->findOrFail($id);
        return view('batches.show', compact('batch'));
    }



    public function expiringBatches(Request $request)
    {
        $days = (int) $request->query('days', 7);

        $start = \Carbon\Carbon::today()->toDateString();
        $end = \Carbon\Carbon::today()->addDays($days)->toDateString();

        $batches = \App\Models\Batch::whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>=', $start)
            ->whereDate('expiry_date', '<=', $end)
            ->orderBy('expiry_date', 'asc')
            ->get();

        // debug log
        // \Log::info('Expiring batches fetched', ['days' => $days, 'count' => $batches->count()]);
        Log::info('Expiring batches fetched', ['days' => $days, 'count' => $batches->count()]);

        if ($request->query('debug')) {
            return response()->json(['sql_count' => $batches->count(), 'rows' => $batches]);
        }

        return response()->json(['data' => $batches]);
    }
}
