<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Tampilkan semua data
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // Tampilkan form tambah
    public function create()
    {
        return view('products.create');
    }

    // Simpan data ke database
    public function store(Request $request)
    {
        Product::create($request->all());
        return redirect()->route('products.index');
    }

    // (opsional, jarang dipakai)
    public function show(Product $product)
    {
        //
    }

    // Tampilkan form edit
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Update data
    public function update(Request $request, Product $product)
    {
        $product->update($request->all());
        return redirect()->route('products.index');
    }

    // Hapus data
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index');
    }
}