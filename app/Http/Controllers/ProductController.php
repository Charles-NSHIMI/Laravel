<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->paginate(5);
          
        return view('products.index', compact('products'))
                    ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
       * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $request->validate(['name'=>'required|unique:products,name', 'detail'=>'required']);
        $products= new Product();
        $products->name=$request->name;
        $products->detail=$request->detail;
        $products->save();
        return redirect()->route('products.index')->with('success', 'Enregistrement réussi.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product=Product::find($id);
        return view('products.show',compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product=Product::find($id);
        return view('products.edit',compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate(['name'=>'required', 'detail'=>'required']);
        $product=Product::find($request->id);
        $product->name=$request->name;
        $product->detail=$request->detail;
        $product->update();
          
        return redirect()->route('products.index')->with('success','Product updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product=Product::find($id);
        $product->delete();
           
        return redirect()->route('products.index')->with('success','Product deleted successfully');
    }
}
