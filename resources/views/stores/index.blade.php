@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-3">Data Master Toko (Offline & Online)</h3>

<div class="card card-bw mb-4">
    <div class="card-header card-header-bw">Tambah Toko Baru</div>
    <div class="card-body">
        <form action="{{ route('stores.store') }}" method="POST" class="row g-2">
            @csrf
            <div class="col-md-4">
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Nama Toko">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <select name="channel" class="form-select">
                    <option value="offline">Toko Fisik (Offline)</option>
                    <option value="online">Toko Online</option>
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="address" class="form-control" placeholder="Alamat / Platform">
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
            <tr><th>Nama Toko</th><th>Kanal</th><th>Alamat</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($stores as $s)
                <tr>
                    <td class="fw-bold">{{ $s->name }}</td>
                    <td><span class="badge bg-dark">{{ strtoupper($s->channel) }}</span></td>
                    <td>{{ $s->address ?? '-' }}</td>
                    <td>
                        <form action="{{ route('stores.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus toko ini?')">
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