<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductSubProduct;

class ProductSubProductController extends Controller
{
    /**
     * Display a listing of sub-products
     */
    public function index()
    {
        $subProducts = ProductSubProduct::with('product')->paginate(10);
        return view('admin.sub-products.index', compact('subProducts'));
    }
    
    /**
     * Show the form for creating a new sub-product
     */
    public function create()
    {
        $products = Product::where('status', 1)->get();
        return view('admin.sub-products.create', compact('products'));
    }

    /**
     * Store a newly created sub-product
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:product,id',
            'title_1' => 'required|string|max:500',
            'title_2' => 'nullable|string|max:500'
        ]);

        // Check if sub-product already exists
        $exists = ProductSubProduct::where('product_id', $validated['product_id'])
                    ->where('title_1', $validated['title_1'])
                    ->exists();

        if($exists) {
            return back()->withErrors(['title_1' => 'This sub-product already exists for selected product'])->withInput();
        }

        ProductSubProduct::create($validated);

        return redirect()->route('admin.sub-products.index')
                        ->with('success', 'Sub-product created successfully');
    }

    /**
     * Show the form for editing a sub-product
     */
    public function edit($id)
    {
        $subProduct = ProductSubProduct::findOrFail($id);
        $products = Product::where('status', 1)->get();
        return view('admin.sub-products.edit', compact('subProduct', 'products'));
    }
    

    /**
     * Update the specified sub-product
     */
    public function update(Request $request, $id)
    { 
        $subProduct = ProductSubProduct::findOrFail($id);
        $validated = $request->validate([
            'product_id' => 'required|exists:product,id',
            'title_1' => 'required|string|max:500',
            'title_2' => 'nullable|string|max:500'
        ]);

        $subProduct->update($validated);

        return redirect()->route('admin.sub-products.index')
                        ->with('success', 'Sub-product updated successfully');
    }

    /**
     * Remove the specified sub-product
     */
    public function destroy($id)
    {
        $subProduct = ProductSubProduct::findOrFail($id);
        $subProduct->delete();
        
        return redirect()->route('admin.sub-products.index')
                        ->with('success', 'Sub-product deleted successfully');
    }
    
}