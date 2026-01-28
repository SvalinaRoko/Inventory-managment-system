<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Size;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Support\Facades\Auth;
class ProductsController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products=Product::all();
        return view('products.index',compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        $categories = Category::all();
        $sizes = Size::all();
        return view('products.create', compact('suppliers','categories','sizes'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request){
        $product = new Product($request->validated());
        $product->user_id = Auth::id();
        $product->save();
        // dd($request->all(), $request->validated());
        

        return redirect()->route('products');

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
    public function edit(string $id)
    {

        $product = Product::findOrFail($id);
        $suppliers = Supplier::all();
        $categories = Category::all();
        $sizes = Size::all();

        return view('products.edit', compact('product', 'suppliers', 'categories', 'sizes'));


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $product = Product::findOrFail($id);
        $product->update([
            'title' => $request->input('name'),
            'description' => $request->input('description'),
            'quantity' => $request->input('quantity'),
            'price' => $request->input('price'),
            'code' => $request->input('code'),
            'size' => $request->input('size'),
            'category' => $request->input('category'),
            'supplier' => $request->input('supplier'),
        ]);

        return redirect()->route('products')->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Product::destroy($id);
        return redirect()->route('products');
    }
}
