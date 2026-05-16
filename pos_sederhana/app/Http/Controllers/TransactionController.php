<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('items.product')->latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    public function receipt($id)
    {
        $transaction = Transaction::with('items.product')->findOrFail($id);
        return view('transactions.receipt', compact('transaction'));
    }

    public function exportCsv()
    {
        $transactions = Transaction::with('items.product')->latest()->get();
        
        $filename = 'laporan_penjualan_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($transactions) {
            $file = fopen('php://output', 'w');
            // BOM for Excel UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, ['No Invoice', 'Tanggal', 'Items', 'Subtotal', 'Diskon', 'Pajak', 'Total', 'Dibayar', 'Kembalian', 'Metode Bayar']);
            
            foreach ($transactions as $trx) {
                $items = $trx->items->map(function($item) {
                    $name = $item->product ? $item->product->name : 'Terhapus';
                    return $item->quantity . 'x ' . $name;
                })->implode('; ');
                
                fputcsv($file, [
                    'INV-' . str_pad($trx->id, 5, '0', STR_PAD_LEFT),
                    $trx->created_at->format('d/m/Y H:i'),
                    $items,
                    $trx->subtotal,
                    $trx->discount,
                    $trx->tax,
                    $trx->total_amount,
                    $trx->paid_amount,
                    $trx->change,
                    $trx->payment_method ?? 'cash'
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
