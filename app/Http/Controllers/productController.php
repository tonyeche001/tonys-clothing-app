<?php

namespace App\Http\Controllers;
use App\Models\Product;

use Illuminate\Http\Request;

class productController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' =>'required|numeric|min:0',
            'category' =>'required|in:male,female,accessories',
            'product_type' => 'nullable|string|max:255',
            'stock' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'is_new_arrival' => 'nullable|boolean'
        ]);
        if($request->hasFile('image')) {
            $validate['image_path'] = $request->file('image')->store('products','public');
        }
        $validate['is_new_arrival'] = $request->has('is_new_arrival');
        product::create($validate);
        return redirect()->route('products.index')->with('success', 'Product added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    
    
    {
        return view('admin.edit',compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
         $validate = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' =>'required|numeric|min:0',
            'category' =>'required|in:male,female,accessories',
            'product_type' => 'nullable|string|max:255',
            'stock' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048'
        ]);
        if($request->hasFile('image')) {
            $validate['image_path'] = $request->file('image')->store('products','public');
        }
        $validate['is_new_arrival'] = $request->has('is_new_arrival');
        $product->update($validate);
        return redirect()->route('products.index')->with('success', 'Product added successfully!');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)

    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted!');
    }
}
