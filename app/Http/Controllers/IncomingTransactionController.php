<?php

namespace App\Http\Controllers;

use App\Models\IncomingTransaction;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Store;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncomingTransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = $this->filteredQuery($request)->paginate(10)->withQueryString();
        $products = Product::all();
        $stores = Store::all();
        $vendors = Vendor::all();
        $categories = Product::distinct()->pluck('category');

        return view('transactions.index', compact('transactions', 'products', 'stores', 'vendors', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'store_id' => 'required|exists:stores,id',
            'vendor_id' => 'required|exists:vendors,id',
            'quantity' => 'required|integer|min:1',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $data['transaction_code'] = 'TRX-' . now()->format('YmdHis') . '-' . random_int(100, 999);
        $data['user_id'] = auth()->id();
        $data['status'] = 'Diajukan';

        IncomingTransaction::create($data);
        return back()->with('success', 'Transaksi barang masuk berhasil diajukan.');
    }

    public function updateStatus(Request $request, IncomingTransaction $transaction)
    {
        $request->validate(['status' => 'required|in:Diterima,Selesai,Dibatalkan']);
        $newStatus = $request->status;

        $berhasil = DB::transaction(function () use ($transaction, $newStatus) {
            // ambil data terbaru dan kunci, supaya stok tidak bertambah dua kali
            $trx = IncomingTransaction::lockForUpdate()->findOrFail($transaction->id);

            $allowed = [
                'Diajukan' => ['Diterima', 'Dibatalkan'],
                'Diterima' => ['Selesai', 'Dibatalkan'],
            ];

            if (!in_array($newStatus, $allowed[$trx->status] ?? [])) {
                return false;
            }

            $trx->update(['status' => $newStatus]);

            if ($newStatus === 'Selesai') {
                $stock = ProductStock::firstOrCreate(
                    ['product_id' => $trx->product_id, 'store_id' => $trx->store_id],
                    ['stock' => 0]
                );
                $stock->increment('stock', $trx->quantity);
            }

            return true;
        });

        if (!$berhasil) {
            return back()->withErrors(['status' => 'Perubahan status tidak diizinkan.']);
        }

        return back()->with('success', "Status transaksi diubah menjadi {$newStatus}.");
    }

    public function exportCsv(Request $request)
    {
        $transactions = $this->filteredQuery($request)->get();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="laporan-barang-masuk.csv"',
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Kode Transaksi', 'Tanggal', 'Produk', 'Toko', 'Vendor', 'Jumlah', 'Status']);
            foreach ($transactions as $t) {
                fputcsv($file, [
                    $t->transaction_code,
                    $t->transaction_date,
                    $t->product->name ?? '-',
                    $t->store->name ?? '-',
                    $t->vendor->name ?? '-',
                    $t->quantity,
                    $t->status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function filteredQuery(Request $request)
    {
        $query = IncomingTransaction::with(['product', 'store', 'vendor', 'user']);

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }
        if ($request->filled('store_id')) {
            $query->where('store_id', $request->store_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('channel')) {
            $query->whereHas('store', fn($q) => $q->where('channel', $request->channel));
        }
        if ($request->filled('category')) {
            $query->whereHas('product', fn($q) => $q->where('category', $request->category));
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('transaction_code', 'like', "%{$s}%")
                  ->orWhereHas('product', fn($p) => $p->where('name', 'like', "%{$s}%")
                                                       ->orWhere('code', 'like', "%{$s}%"));
            });
        }

        $sortBy = in_array($request->sort_by, ['transaction_date', 'quantity']) ? $request->sort_by : 'transaction_date';
        $dir = $request->dir === 'asc' ? 'asc' : 'desc';

        return $query->orderBy($sortBy, $dir)->orderByDesc('id');
    }
}