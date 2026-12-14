@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Transaksi Barang Masuk & Laporan</h3>
    <div class="no-print d-flex gap-2">
        <a href="{{ route('reports.csv', request()->query()) }}" class="btn btn-bw btn-sm">Export CSV</a>
        <button onclick="window.print()" class="btn btn-outline-dark btn-sm">Cetak / Export PDF</button>
    </div>
</div>

<!-- Form Input Transaksi (Khusus Storage Management) -->
@if(auth()->user()->role === 'storage_management')
<div class="card card-bw mb-4 no-print">
    <div class="card-header card-header-bw">Ajukan Transaksi Barang Masuk</div>
    <div class="card-body">
        <form action="{{ route('transactions.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Produk</label>
                <select name="product_id" class="form-select @error('product_id') is-invalid @enderror">
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ old('product_id') == $p->id ? 'selected' : '' }}>{{ $p->code }} - {{ $p->name }}</option>
                    @endforeach
                </select>
                @error('product_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Toko Tujuan</label>
                <select name="store_id" class="form-select @error('store_id') is-invalid @enderror">
                    <option value="">-- Pilih Toko --</option>
                    @foreach($stores as $s)
                        <option value="{{ $s->id }}" {{ old('store_id') == $s->id ? 'selected' : '' }}>{{ $s->name }} ({{ strtoupper($s->channel) }})</option>
                    @endforeach
                </select>
                @error('store_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Vendor</label>
                <select name="vendor_id" class="form-select @error('vendor_id') is-invalid @enderror">
                    <option value="">-- Pilih Vendor --</option>
                    @foreach($vendors as $v)
                        <option value="{{ $v->id }}" {{ old('vendor_id') == $v->id ? 'selected' : '' }}>{{ $v->name }}</option>
                    @endforeach
                </select>
                @error('vendor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Jumlah (pcs)</label>
                <input type="number" name="quantity" value="{{ old('quantity') }}" class="form-control @error('quantity') is-invalid @enderror" placeholder="Contoh: 20">
                @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Tanggal Masuk</label>
                <input type="date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" class="form-control @error('transaction_date') is-invalid @enderror">
                @error('transaction_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Catatan (Opsional)</label>
                <input type="text" name="notes" value="{{ old('notes') }}" class="form-control" placeholder="Keterangan tambahan...">
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-bw w-100">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endif

<!-- Pencarian, Filter & Urutan -->
<div class="card card-bw mb-3 no-print">
    <div class="card-body">
                <form method="GET" action="{{ route('transactions.index') }}" class="row g-2">
            <div class="col-md-3">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama / kode produk...">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="channel" class="form-select form-select-sm">
                    <option value="">Semua Kanal</option>
                    <option value="offline" {{ request('channel') == 'offline' ? 'selected' : '' }}>Offline</option>
                    <option value="online" {{ request('channel') == 'online' ? 'selected' : '' }}>Online</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(['Diajukan', 'Diterima', 'Selesai', 'Dibatalkan'] as $st)
                        <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="store_id" class="form-select form-select-sm">
                    <option value="">Semua Toko</option>
                    @foreach($stores as $store)
                        <option value="{{ $store->id }}" {{ request('store_id') == $store->id ? 'selected' : '' }}>{{ $store->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control form-control-sm" title="Dari tanggal">
            </div>
            <div class="col-md-2">
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control form-control-sm" title="Sampai tanggal">
            </div>
            <div class="col-md-3">
                <select name="sort_by" class="form-select form-select-sm">
                    <option value="transaction_date" {{ request('sort_by') == 'transaction_date' ? 'selected' : '' }}>Urut: Tanggal</option>
                    <option value="quantity" {{ request('sort_by') == 'quantity' ? 'selected' : '' }}>Urut: Jumlah</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="dir" class="form-select form-select-sm">
                    <option value="desc" {{ request('dir') != 'asc' ? 'selected' : '' }}>Terbesar / Terbaru</option>
                    <option value="asc" {{ request('dir') == 'asc' ? 'selected' : '' }}>Terkecil / Terlama</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-bw btn-sm w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Daftar Transaksi -->
<div class="card card-bw">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Toko & Kanal</th>
                    <th>Vendor</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    @if(auth()->user()->role === 'storage_management')
                        <th class="no-print">Ubah Status</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                    <tr>
                        <td class="fw-bold">{{ $trx->transaction_code }}</td>
                        <td>{{ $trx->transaction_date }}</td>
                        <td>{{ $trx->product->name }} <br><small class="text-muted">{{ $trx->product->code }} | {{ $trx->product->category }}</small></td>
                        <td>{{ $trx->store->name }} <span class="badge bg-secondary">{{ strtoupper($trx->store->channel) }}</span></td>
                        <td>{{ $trx->vendor->name }}</td>
                        <td class="fw-bold">{{ $trx->quantity }} pcs</td>
                        <td>
                            <span class="badge {{ $trx->status == 'Selesai' ? 'bg-dark' : ($trx->status == 'Dibatalkan' ? 'bg-danger' : 'bg-secondary') }}">
                                {{ $trx->status }}
                            </span>
                        </td>
                        @if(auth()->user()->role === 'storage_management')
                            <td class="no-print">
                                @if(in_array($trx->status, ['Diajukan', 'Diterima']))
                                    <form action="{{ route('transactions.updateStatus', $trx) }}" method="POST" class="d-flex gap-1">
                                        @csrf @method('PATCH')
                                        @if($trx->status == 'Diajukan')
                                            <button name="status" value="Diterima" class="btn btn-bw btn-sm">Terima</button>
                                        @elseif($trx->status == 'Diterima')
                                            <button name="status" value="Selesai" class="btn btn-bw btn-sm">Selesai (+Stok)</button>
                                        @endif
                                        <button name="status" value="Dibatalkan" class="btn btn-outline-danger btn-sm">Batal</button>
                                    </form>
                                @else
                                    <small class="text-muted">Final</small>
                                @endif
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Data transaksi tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3 no-print">{{ $transactions->links() }}</div>
@endsection