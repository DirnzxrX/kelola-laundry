@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-success">Kelola Pengguna</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('users.create') }}" class="btn btn-success">Tambah Pengguna</a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-success">Kembali ke Dashboard</a>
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
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Outlet</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                    <tr>
                        <td>{{ $u->nama }}</td>
                        <td>{{ $u->username }}</td>
                        <td><span class="badge bg-success-subtle text-success">{{ $u->role }}</span></td>
                        <td>{{ optional($u->outlets)->nama }}</td>
                        <td>
                            <a class="btn btn-outline-success btn-sm" href="{{ route('users.edit',$u->id) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('users.destroy',$u->id) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus pengguna ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $users->links() }}</div>
    </div>
</div>
@endsection

