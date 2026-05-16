<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\HeldOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Product::where('stock', '>', 0);
        
        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }
        
        $products = $query->get();
        $heldOrders = HeldOrder::latest()->get();
        
        return view('pos.index', compact('products', 'categories', 'heldOrders'));
    }

    // Barcode search endpoint (AJAX)
    public function searchBarcode(Request $request)
    {
        $barcode = $request->input('barcode');
        $product = Product::where('barcode', $barcode)->where('stock', '>', 0)->first();
        
        if ($product) {
            return response()->json([
                'found' => true,
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'stock' => $product->stock
            ]);
        }
        
        return response()->json(['found' => false]);
    }

    // Hold order
    public function holdOrder(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:100',
            'cart_data' => 'required|json'
        ]);

        HeldOrder::create([
            'label' => $request->label,
            'cart_data' => $request->cart_data
        ]);

        return redirect()->route('pos.index')->with('success', 'Pesanan berhasil ditunda.');
    }

    // Resume held order
    public function resumeOrder($id)
    {
        $order = HeldOrder::findOrFail($id);
        $cartData = $order->cart_data;
        $order->delete();
        
        return redirect()->route('pos.index')->with('resumed_cart', json_encode($cartData));
    }

    // Delete held order
    public function deleteHeldOrder($id)
    {
        HeldOrder::findOrFail($id)->delete();
        return redirect()->route('pos.index')->with('success', 'Pesanan tertunda dihapus.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'subtotal' => 'required|numeric',
            'tax' => 'required|numeric',
            'discount' => 'required|numeric',
            'total_amount' => 'required|numeric',
            'paid_amount' => 'required|numeric|gte:total_amount',
            'payment_method' => 'required|string',
            'cart' => 'required|json'
        ]);

        $cartItems = json_decode($request->cart, true);
        if (empty($cartItems)) {
            return back()->with('error', 'Keranjang kosong!');
        }

        DB::beginTransaction();
        try {
            $change = $request->paid_amount - $request->total_amount;
            
            $transaction = Transaction::create([
                'subtotal' => $request->subtotal,
                'tax' => $request->tax,
                'discount' => $request->discount,
                'total_amount' => $request->total_amount,
                'paid_amount' => $request->paid_amount,
                'change' => $change,
                'payment_method' => $request->payment_method
            ]);

            foreach ($cartItems as $item) {
                $product = Product::findOrFail($item['id']);
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stok {$product->name} tidak cukup (Sisa: {$product->stock}).");
                }
                
                $product->stock -= $item['quantity'];
                $product->save();

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price
                ]);
            }

            DB::commit();
            return redirect()->route('transactions.receipt', $transaction->id)->with('success', 'Transaksi berhasil disimpan!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
