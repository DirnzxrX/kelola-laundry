@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm">
    <div class="card-header" style="background:linear-gradient(90deg,#2e7d32,#1b5e20); color:white;"><strong>Edit Paket</strong></div>
    <div class="card-body">
    <form method="POST" action="{{ route('pakets.update', $paket->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Outlet</label>
            <select name="id_outlet" class="form-control" required>
                @foreach($outlets as $outlet)
                    <option value="{{ $outlet->id }}" {{ $paket->id_outlet == $outlet->id ? 'selected' : '' }}>
                        {{ $outlet->nama }}
                    </option>
                @endforeach
            </select>
        </div>
       <div class="mb-3">
            <label>Jenis</label>
        <select name="jenis" class="form-control" required>
            <option value="kiloan" {{ $paket->jenis == 'kiloan' ? 'selected' : '' }}>Kiloan</option>
            <option value="selimut" {{ $paket->jenis == 'selimut' ? 'selected' : '' }}>Selimut</option>
            <option value="bed_cover" {{ $paket->jenis == 'bed_cover' ? 'selected' : '' }}>Bed Cover</option>
            <option value="kaos" {{ $paket->jenis == 'kaos' ? 'selected' : '' }}>Kaos</option>
            <option value="lain" {{ $paket->jenis == 'lain' ? 'selected' : '' }}>Lain</option>
      </select>
        </div>
        <div class="mb-3">
            <label>Nama Paket</label>
            <input type="text" name="nama_paket" class="form-control" value="{{ $paket->nama_paket }}" required>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ $paket->harga }}" required>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('pakets.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-success">Kembali ke Dashboard</a>
    </form>
    </div>
    </div>
</div>
@endsection
