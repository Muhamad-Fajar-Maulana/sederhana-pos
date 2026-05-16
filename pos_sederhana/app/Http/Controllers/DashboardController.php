<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        $todayRevenue = Transaction::whereDate('created_at', $today)->sum('total_amount');
        $todayOrders = Transaction::whereDate('created_at', $today)->count();
        $totalProducts = Product::count();
        
        $topItems = TransactionItem::with('product')
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('todayRevenue', 'todayOrders', 'totalProducts', 'topItems'));
    }
}
