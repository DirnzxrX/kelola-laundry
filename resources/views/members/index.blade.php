@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-success">Daftar Member</h2>
        <div class="d-flex gap-2">
        <a href="{{ route('members.create') }}" class="btn btn-success">Tambah Member</a>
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
                <th>Jenis Kelamin</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($members as $i => $member)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $member->nama }}</td>
                <td>{{ $member->alamat }}</td>
                <td>{{ $member->jenis_kelamin }}</td>
                <td>{{ $member->telepon }}</td>
                <td>
                    <a href="{{ route('members.edit', $member->id) }}" class="btn btn-outline-success btn-sm">Edit</a>
                    <form action="{{ route('members.destroy', $member->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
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
