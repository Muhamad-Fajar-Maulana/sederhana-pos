<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Illuminate\Http\Request;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with('product')->latest()->get();
        $products = Product::orderBy('name')->get();
        return view('stockins.index', compact('stockIns', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'supplier' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);

        // Create log
        StockIn::create($request->all());

        // Add stock to product
        $product = Product::findOrFail($request->product_id);
        $product->stock += $request->quantity;
        $product->save();

        return redirect()->back()->with('success', "Stok {$product->name} berhasil ditambah {$request->quantity} unit.");
    }
}
