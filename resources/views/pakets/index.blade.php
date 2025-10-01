@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-success">Daftar Paket</h2>
         <div class="d-flex gap-2">
        <a href="{{ route('pakets.create') }}" class="btn btn-success">Tambah Paket</a>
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
                <th>Outlet</th>
                <th>Jenis</th>
                <th>Nama Paket</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pakets as $i => $paket)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $paket->outlet->nama }}</td>
                <td>{{ $paket->jenis }}</td>
                <td>{{ $paket->nama_paket }}</td>
                <td>Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('pakets.edit', $paket->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('pakets.destroy', $paket->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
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
