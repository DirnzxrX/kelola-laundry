@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm">
    <div class="card-header" style="background:linear-gradient(90deg,#2e7d32,#1b5e20); color:white;"><strong>Tambah Paket</strong></div>
    <div class="card-body">
    <form method="POST" action="{{ route('pakets.store') }}">
        @csrf
        <div class="mb-3">
            <label>Outlet</label>
            <select name="id_outlet" class="form-control" required>
                <option value="">Pilih Outlet</option>
                @foreach($outlets as $outlet)
                    <option value="{{ $outlet->id }}">{{ $outlet->nama }}</option>
                @endforeach
            </select>
        </div>
       <div class="mb-3">
    <label>Jenis</label>
            <select name="jenis" class="form-control" required>
                <option value="">Pilih Jenis</option>
                <option value="kiloan">Kiloan</option>
                <option value="selimut">Selimut</option>
                <option value="bed_cover">Bed Cover</option>
                <option value="kaos">Kaos</option>
                <option value="lain">Lain</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Nama Paket</label>
            <input type="text" name="nama_paket" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('pakets.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-success">Kembali ke Dashboard</a>
    </form>
    </div>
    </div>
</div>
@endsection
