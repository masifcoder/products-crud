<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {

        $products =  Product::latest()->get();
        // $products = Product::latest()->limit(1)->get();
        // $products = Product::where("product_price", ">", 500)->get();
        // $products = Product::findOrFail(5);
        // dd($products);

        // $products = Product::where('product_name', 'like', '%logitech%')->get();
        // dd($products);

        // return view('products.index', ['products' => $products]);

        return view('products.index', compact('products'));
        // return view('products.index', ['products' => $products, 'myAge' => $age]);

    }

    public function create()
    {

        return view('products.create');
    }

    // store a product
    public function store(Request $request)
    {

        // dd($request->all());
        // dd($request->product_name);

        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:100'],
            'product_price' => ['required', 'numeric', 'min:0'],
            'product_desc' => ['required', 'string'],
        ]);

        // dd($validated);
        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');

    }

    // delete a product
    public function destroy(Product $product)
    {

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product successfully deleted');

    }

    // show edit form
    public function edit(Product $product)
    {
        // dd($product);
        return view('products.edit-form', compact('product'));
    }

    // store updated data
    public function update(Request $request, Product $product)
    {

        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:100'],
            'product_price' => ['required', 'numeric', 'min:0'],
            'product_desc' => ['required', 'string'],
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product successfully updated');

    }


    public function viewProduct() {

        return view("products.view");
    }
}
