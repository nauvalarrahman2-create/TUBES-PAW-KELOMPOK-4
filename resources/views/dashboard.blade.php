@extends('layouts.app')

@section('content')
<h2 class="fw-bold mb-4">Dashboard</h2>

<!-- Kartu Ringkasan Stok Offline & Online -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card card-bw text-center py-3">
            <div class="card-body">
                <h6 class="text-muted fw-semibold">Total Stok Toko Fisik (Offline)</h6>
                <h1 class="fw-bold display-5 mb-0">{{ $totalOffline }} pcs</h1>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-bw text-center py-3">
            <div class="card-body">
                <h6 class="text-muted fw-semibold">Total Stok Toko Online</h6>
                <h1 class="fw-bold display-5 mb-0">{{ $totalOnline }} pcs</h1>
            </div>
        </div>
    </div>
</div>

<!-- Baris Bawah: Produk Stok Menipis & Rekap Stok per Kategori (Tanpa Grafik) -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card card-bw h-100">
            <div class="card-header card-header-bw d-flex justify-content-between align-items-center">
                <span>Produk dengan Stok Menipis</span>
                <img src="{{ asset('images/logo-blackangel.jpeg') }}" alt="Logo" style="width: 24px; height: 24px; border-radius: 50%;">
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Toko</th>
                            <th>Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockProducts as $item)
                            <tr>
                                <td class="fw-medium">{{ $item->product->name }}</td>
                                <td>{{ $item->store->name }}</td>
                                <td class="fw-bold text-danger">{{ $item->stock }} pcs</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Semua stok dalam batas aman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-bw h-100">
            <div class="card-header card-header-bw">Rekapitulasi Total Stok per Kategori</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kategori Kaos</th>
                            <th class="text-end">Total Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stockByCategory as $cat)
                            <tr>
                                <td class="fw-medium">{{ $cat->category }}</td>
                                <td class="text-end fw-bold">{{ $cat->total }} pcs</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center text-muted py-3">Belum ada data stok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Barang Masuk Terbaru -->
<div class="card card-bw">
    <div class="card-header card-header-bw">Transaksi Barang Masuk Terbaru</div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Toko</th>
                    <th>Vendor</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestTransactions as $trx)
                    <tr>
                        <td>{{ $trx->transaction_code }}</td>
                        <td>{{ $trx->transaction_date }}</td>
                        <td>{{ $trx->product->name }}</td>
                        <td>{{ $trx->store->name }}</td>
                        <td>{{ $trx->vendor->name }}</td>
                        <td class="fw-bold">{{ $trx->quantity }} pcs</td>
                        <td><span class="badge bg-dark">{{ $trx->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection