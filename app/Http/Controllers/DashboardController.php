<?php

namespace App\Http\Controllers;

use App\Models\IncomingTransaction;
use App\Models\ProductStock;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stockByChannel = ProductStock::join('stores', 'product_stocks.store_id', '=', 'stores.id')
            ->select('stores.channel', DB::raw('SUM(product_stocks.stock) as total'))
            ->groupBy('stores.channel')
            ->pluck('total', 'channel');

        $totalOffline = $stockByChannel['offline'] ?? 0;
        $totalOnline = $stockByChannel['online'] ?? 0;

        $lowStockProducts = ProductStock::with(['product', 'store'])
            ->whereHas('product', fn($q) => $q->whereColumn('product_stocks.stock', '<=', 'products.min_stock'))
            ->get();

        $stockByCategory = ProductStock::join('products', 'product_stocks.product_id', '=', 'products.id')
            ->select('products.category', DB::raw('SUM(product_stocks.stock) as total'))
            ->groupBy('products.category')
            ->get();

        $latestTransactions = IncomingTransaction::with(['product', 'store', 'vendor'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalOffline', 'totalOnline', 'lowStockProducts', 'stockByCategory', 'latestTransactions'
        ));
    }
}
