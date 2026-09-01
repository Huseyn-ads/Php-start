<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRequest;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('products.index', ['products' => $products]);
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(StoreRequest $request)
    {   
        $data = $request->validated();
        Product::create($data);
        return redirect(route('product.index'));
    }

    public function edit(Product $product){
        return view('products.edit', ['product'=> $product]);
    }

    public function update(Product $product, StoreRequest $request){
        $data = $request->validated();

        $product->update($data);

        return redirect(route('product.index'))->with('success','Product Updated Succesfully');
    }

    public function delete(Product $product){
        $product->delete();
        return redirect(route('product.index'))->with('success','Product Updated Succesfully');
    }
}
