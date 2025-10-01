@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header" style="background:linear-gradient(90deg,#2e7d32,#1b5e20); color:white;">Edit Pengguna</div>
        <div class="card-body">
            <form method="POST" action="{{ route('users.update',$user->id) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nama</label>
                        <input class="form-control" name="nama" value="{{ $user->nama }}" required />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Username</label>
                        <input class="form-control" name="username" value="{{ $user->username }}" required />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Password (kosongkan jika tidak ubah)</label>
                        <input type="password" class="form-control" name="password" />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            @foreach(['admin','kasir','owner'] as $r)
                                <option value="{{ $r }}" {{ $user->role==$r?'selected':'' }}>{{ $r }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Outlet</label>
                        <select name="id_outlet" class="form-select">
                            <option value="">- none -</option>
                            @foreach($outlets as $o)
                                <option value="{{ $o->id }}" {{ $user->id_outlet==$o->id?'selected':'' }}>{{ $o->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-success">Simpan</button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-success">Kembali ke Dashboard</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

