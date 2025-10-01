@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-success">Daftar Outlet</h2>
        <div class="d-flex gap-2">
        <a href="{{ route('outlets.create') }}" class="btn btn-success">Tambah Outlet</a>
        <a href="{{ route('dashboard') }}" class="btn btn-success">Kembali</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
    <div class="table-responsive">
    <table class="table table-striped align-middle mb-0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($outlets as $index => $outlet)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $outlet->nama }}</td>
                <td>{{ $outlet->alamat }}</td>
                <td>{{ $outlet->telepon }}</td>
                <td>
                    <a href="{{ route('outlets.edit', $outlet->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('outlets.destroy', $outlet->id) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus outlet ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    </div>
</div>
@endsection
