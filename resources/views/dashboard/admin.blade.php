@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        {{-- Sidebar --}}
        <div class="col-md-3 col-lg-2 p-0">
            <div class="d-flex flex-column vh-100 shadow-sm"
                 style="background: linear-gradient(180deg, var(--purple), var(--purple-dark)); color:white;">
                <div class="p-3 border-bottom border-light">
                    <h4 class="fw-bold">Admin Panel</h4>
                    <p class="mb-0">Halo, {{ $user->nama }}</p>
                </div>
                <ul class="nav flex-column mt-3">
                    <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link text-white"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                    <li class="nav-item"><a href="{{ route('outlets.index') }}" class="nav-link text-white"><i class="bi bi-shop me-2"></i>Kelola Outlet</a></li>
                    <li class="nav-item"><a href="{{ route('pakets.index') }}" class="nav-link text-white"><i class="bi bi-box-seam me-2"></i>Kelola Produk</a></li>
                    <li class="nav-item"><a href="{{ route('members.index') }}" class="nav-link text-white"><i class="bi bi-people me-2"></i>Registrasi Pelanggan</a></li>
                    <li class="nav-item"><a href="{{ route('users.index') }}" class="nav-link text-white"><i class="bi bi-person-gear me-2"></i>Kelola Pengguna</a></li>
                    <li class="nav-item"><a href="{{ route('admin.transaksi.index') }}" class="nav-link text-white"><i class="bi bi-receipt me-2"></i>Transaksi</a></li>
                    <li class="nav-item"><a href="{{ route('admin.transaksi.history') }}" class="nav-link text-white"><i class="bi bi-clock-history me-2"></i>Riwayat</a></li>
                    <li class="nav-item"><a href="{{ route('admin.laporan.index') }}" class="nav-link text-white"><i class="bi bi-file-earmark-text me-2"></i>Laporan</a></li>
                    <li class="nav-item"><a href="{{ route('admin.activities.index') }}" class="nav-link text-white"><i class="bi bi-clipboard-data me-2"></i>Aktivitas Log</a></li>
                    <li class="nav-item mt-auto">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100 mt-3"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Konten Utama --}}
        <div class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="fw-bold text-primary m-0">📊 Dashboard Admin</h2>
                <span class="badge bg-primary-subtle text-primary px-3 py-2">Selamat datang, {{ $user->nama }}</span>
            </div>
            <hr class="mt-3">

            {{-- Cards Ringkasan --}}
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0" style="border-top: 4px solid var(--purple);">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><i class="bi bi-shop me-2"></i>Total Outlet</h5>
                            <p class="h2 fw-bold mb-0">{{ $totalOutlet }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0" style="border-top: 4px solid var(--purple);">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><i class="bi bi-box-seam me-2"></i>Total Produk</h5>
                            <p class="h2 fw-bold mb-0">{{ $totalPaket }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0" style="border-top: 4px solid var(--purple);">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><i class="bi bi-people me-2"></i>Total Pengguna</h5>
                            <p class="h2 fw-bold mb-0">{{ $totalUser }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel Transaksi Terbaru --}}
            <div class="card mt-4 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-primary">Transaksi Terbaru</h5>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Pelanggan</th>
                                <th>Item</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksis as $trx)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $trx->pelanggan->nama ?? $trx->member->nama ?? '-' }}</td>
                                    <td>{{ $trx->detailTransaksis->count() }} item</td>
                                    <td>Rp {{ number_format($trx->total ?? 0, 0, ',', '.') }}</td>
                                    <td><span class="badge bg-primary">{{ $trx->status }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada transaksi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
