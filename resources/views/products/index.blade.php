@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-3">Data Master Produk (Kaos)</h3>

<div class="card card-bw mb-4">
    <div class="card-header card-header-bw">Tambah Produk Baru</div>
    <div class="card-body">
        <form action="{{ route('products.store') }}" method="POST" class="row g-2">
            @csrf
            <div class="col-md-2">
                <input type="text" name="code" value="{{ old('code') }}" class="form-control @error('code') is-invalid @enderror" placeholder="Kode (BA-004)">
                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nama Produk">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <input type="text" name="category" value="{{ old('category') }}" class="form-control @error('category') is-invalid @enderror" placeholder="Kategori (Kaos Polos / Oversize)">
                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-2">
                <input type="number" name="min_stock" value="{{ old('min_stock', 10) }}" class="form-control @error('min_stock') is-invalid @enderror" placeholder="Min. Stok">
                @error('min_stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-bw w-100">Tambah</button>
            </div>
        </form>
    </div>
</div>

<div class="card card-bw">
    <div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr><th>Kode</th><th>Nama Produk</th><th>Kategori</th><th>Min. Stok</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                <tr>
                    <td class="fw-bold">{{ $p->code }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->category }}</td>
                    <td>{{ $p->min_stock }} pcs</td>
                    <td>
                        <form action="{{ route('products.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>
@endsection