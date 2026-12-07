<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Store::latest()->get();
        return view('stores.index', compact('stores'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'channel' => 'required|in:offline,online',
            'address' => 'nullable|string',
        ]);
        Store::create($data);
        return back()->with('success', 'Toko berhasil ditambahkan.');
    }

    public function destroy(Store $store)
    {
        $store->delete();
        return back()->with('success', 'Toko berhasil dihapus.');
    }
}