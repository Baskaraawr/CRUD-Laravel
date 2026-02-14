<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;
use Illuminate\View\View;

class productController extends Controller
{
    public function index(): View
    {
        $products = product::all();
        return view('product.index', compact('products'));
    }

    public function show($id): View
    {
        $product = product::findOrFail($id);
        return view('product.show', compact('product'));
    }

    public function create(): View
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|string',
            'title' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        product::create($request->all());

        return redirect()->route('product.index')->with('success', 'Product created successfully.');
    }

    public function edit($id): View
    {
        $product = product::findOrFail($id);
        return view('product.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'image' => 'required|string',
            'title' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $product = product::findOrFail($id);
        $product->update($request->all());

        return redirect()->route('product.index')->with('success', 'Product updated successfully.');
    }

    public function destroy($id)
    {
        $product = product::findOrFail($id);
        $product->delete();

        return redirect()->route('product.index')->with('success', 'Product deleted successfully.');
    }

    
}
