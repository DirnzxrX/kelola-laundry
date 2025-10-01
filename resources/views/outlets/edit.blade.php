@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm">
    <div class="card-header" style="background:linear-gradient(90deg,#2e7d32,#1b5e20); color:white;"><strong>Edit Outlet</strong></div>
    <div class="card-body">
    <form action="{{ route('outlets.update', $outlet->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Outlet</label>
            <input type="text" name="nama" class="form-control" value="{{ $outlet->nama }}" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required>{{ $outlet->alamat }}</textarea>
        </div>
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="telepon" class="form-control" value="{{ $outlet->telepon }}" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('outlets.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-success">Kembali ke Dashboard</a>
    </form>
    </div>
    </div>
</div>
@endsection
