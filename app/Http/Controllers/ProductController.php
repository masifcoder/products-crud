<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {

        $products = Product::latest()->get();

        //return view('products.index', ['products' => $products]);
        return view('products.index', compact('products'));
        

    }

    public function create() {

        return view("products.create");
    }

    // store a product
    public function store(Request $request) {
       
        //dd($request->all());
        // dd($request->product_name);

        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:100'],
            'product_price' => ['required', 'numeric', 'min:0'],
             'product_desc' => ['required', 'string']           
        ]);

        //dd($validated);
        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');


    }


}
