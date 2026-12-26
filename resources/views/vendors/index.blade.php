@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-3">Data Master Vendor</h3>

<div class="card card-bw mb-4">
    <div class="card-header card-header-bw">Tambah Vendor Baru</div>
    <div class="card-body">
        <form action="{{ route('vendors.store') }}" method="POST" class="row g-2">
            @csrf
            <div class="col-md-4">
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Nama Vendor / Konveksi">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <input type="text" name="phone" class="form-control" placeholder="No. Telepon / WA">
            </div>
            <div class="col-md-4">
                <input type="text" name="address" class="form-control" placeholder="Alamat Vendor">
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
            <tr><th>Nama Vendor</th><th>Telepon</th><th>Alamat</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($vendors as $v)
                <tr>
                    <td class="fw-bold">{{ $v->name }}</td>
                    <td>{{ $v->phone ?? '-' }}</td>
                    <td>{{ $v->address ?? '-' }}</td>
                    <td>
                        <form action="{{ route('vendors.destroy', $v) }}" method="POST" onsubmit="return confirm('Hapus vendor ini?')">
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