<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;

class BrandController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Only authenticated users
    }

    // Display all brands
    public function index()
    {
        $brands = Brand::orderBy('name')->get();
        return view('brands.index', compact('brands'));
    }

    // Show create form
    public function create()
    {
        return view('brands.create');
    }

    // Store new brand
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:brands,name|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        Brand::create($request->only('name', 'description', 'is_active'));

        return redirect()->route('brands.index')->with('success', 'Brand created successfully.');
    }

    // Show single brand
    public function show(Brand $brand)
    {
        return view('brands.show', compact('brand'));
    }

    // Show edit form
    public function edit(Brand $brand)
    {
        return view('brands.edit', compact('brand'));
    }

    // Update brand
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => 'required|unique:brands,name,' . $brand->id . '|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $brand->update($request->only('name', 'description', 'is_active'));

        return redirect()->route('brands.index')->with('success', 'Brand updated successfully.');
    }

    // Delete brand
    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('brands.index')->with('success', 'Brand deleted successfully.');
    }
}
