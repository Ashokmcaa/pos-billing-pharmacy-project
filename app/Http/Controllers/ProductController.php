<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category Filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Brand Filter
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        // Status Filter
        if ($request->filled('status')) {
            if ($request->status == 'active') {
                $query->where('is_active', true);
            } elseif ($request->status == 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status == 'out_of_stock') {
                $query->where('stock', '<=', 0);
            }
        }

        // Stock filters
        if ($request->filled('stock_filter')) {
            if ($request->stock_filter == 'low_stock') {
                $query->whereRaw('stock <= min_stock AND stock > 0');
            } elseif ($request->stock_filter == 'out_of_stock') {
                $query->where('stock', '<=', 0);
            } elseif ($request->stock_filter == 'in_stock') {
                $query->where('stock', '>', 0);
            }
        }

        // Price range
        if ($request->filled('price_min')) {
            $query->where('mrp', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('mrp', '<=', $request->price_max);
        }

        // Sorting
        switch ($request->get('sort', 'newest')) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'price_low':
                $query->orderBy('mrp', 'asc');
                break;
            case 'price_high':
                $query->orderBy('mrp', 'desc');
                break;
            case 'stock_low':
                $query->orderBy('stock', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $perPage = $request->get('per_page', 10);
        $products = $query->paginate($perPage);

        // Statistics
        $stats = [
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'low_stock' => Product::whereRaw('stock <= min_stock AND stock > 0')->count(),
            'out_of_stock' => Product::where('stock', '<=', 0)->count(),
            'total_value' => Product::where('stock', '>', 0)->sum(DB::raw('mrp * stock')),
            'new_this_month' => Product::whereMonth('created_at', now()->month)->count(),
        ];

        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();

        return view('products.index', compact(
            'products',
            'stats',
            'categories',
            'brands'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();

        return view('products.create', compact('categories', 'brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // $request->validate([
        //     'name' => 'required|string|max:255',
        //     'barcode' => 'nullable|string|max:100|unique:products,barcode',
        //     'category_id' => 'required|exists:categories,id',
        //     'brand_id' => 'nullable|exists:brands,id',
        //     'unit' => 'required|string|max:50',
        //     'mrp' => 'required|numeric|min:0',
        //     'cost_price' => 'nullable|numeric|min:0',
        //     'selling_price' => 'required|numeric|min:0',
        //     'tax_rate' => 'nullable|numeric|min:0|max:100',
        //     'min_stock' => 'required|integer|min:0',
        //     'description' => 'nullable|string',
        //     'status' => 'boolean',
        //     'is_active' => 'boolean',
        //     'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        // ]);


        try {
            DB::beginTransaction();

            // Debug: Check what we're receiving
            Log::info('Request data:', $request->all());

            $productData = $request->except('image');
            // $productData['status'] = $request->has('status');
            $productData['is_active'] = $request->has('is_active');


            Log::info('Product data before image:', $productData);

            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('products', $imageName, 'public');
                $productData['image'] = $imagePath;
                Log::info('Image stored at:', ['path' => $imagePath]);
            }

            Log::info('Final product data for create:', $productData);


            // Method 1: Using create (check if all fields are fillable)
            $product = Product::create($productData);

            DB::commit();

            return redirect()->route('products.index')
                ->with('success', 'Product created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product creation error:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            return redirect()->back()
                ->with('error', 'Error creating product: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load(['category', 'brand']);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();

        return view('products.edit', compact('product', 'categories', 'brands'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100|unique:products,sku,' . $product->id,
            'description' => 'nullable|string',
            'mrp' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        try {
            DB::beginTransaction();

            $productData = $request->except('image');
            $productData['is_active'] = $request->has('is_active');

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }

                $image = $request->file('image');
                $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('products', $imageName, 'public');
                $productData['image'] = $imagePath;
            }

            $product->update($productData);

            DB::commit();

            return redirect()->route('products.index')
                ->with('success', 'Product updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error updating product: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        try {
            DB::beginTransaction();

            // Delete product image if exists
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();

            DB::commit();

            return redirect()->route('products.index')
                ->with('success', 'Product deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('products.index')
                ->with('error', 'Error deleting product: ' . $e->getMessage());
        }
    }

    /**
     * Handle bulk actions
     */
    public function bulkActions(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:products,id',
            'action' => 'required|in:activate,deactivate,delete,export'
        ]);

        $ids = $request->ids;
        $action = $request->action;

        try {
            DB::beginTransaction();

            switch ($action) {
                case 'activate':
                    Product::whereIn('id', $ids)->update(['is_active' => true]);
                    $message = 'Selected products have been activated successfully.';
                    break;

                case 'deactivate':
                    Product::whereIn('id', $ids)->update(['is_active' => false]);
                    $message = 'Selected products have been deactivated successfully.';
                    break;

                case 'delete':
                    // Delete images first
                    $products = Product::whereIn('id', $ids)->get();
                    foreach ($products as $product) {
                        if ($product->image && Storage::disk('public')->exists($product->image)) {
                            Storage::disk('public')->delete($product->image);
                        }
                    }
                    Product::whereIn('id', $ids)->delete();
                    $message = 'Selected products have been deleted successfully.';
                    break;

                case 'export':
                    return $this->exportProducts($ids);
                    break;
            }

            DB::commit();

            return redirect()->route('products.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('products.index')
                ->with('error', 'An error occurred while processing bulk action.');
        }
    }

    /**
     * Helper method for export
     */
    private function exportProducts($ids)
    {
        $products = Product::with(['category', 'brand'])
            ->whereIn('id', $ids)
            ->get();

        return redirect()->route('products.index')
            ->with('info', 'Export functionality will be implemented soon. ' . $products->count() . ' products selected.');
    }
}
