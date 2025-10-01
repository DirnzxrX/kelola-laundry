@extends('layouts.app')

@section('content')
<style>
    .elegant-card { background: #ffffff; border: 1px solid #dee2e6; border-radius: 14px; box-shadow: 0 10px 25px rgba(111,66,193,.08); color:#212529; }
    .elegant-header { background: linear-gradient(135deg, #6f42c1, #5b2fb6); border-radius: 14px 14px 0 0; padding: 20px 24px; border: none; }
    .elegant-table { background: transparent; color: #212529; }
    .elegant-table thead th { background: #f3eaff; color: #6f42c1; border: none; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; font-size: 12px; }
    .elegant-table tbody tr { background: transparent; border-bottom: 1px solid #dee2e6; transition: background-color .2s ease, transform .2s ease; }
    .elegant-table tbody tr:hover { background: #f3eaff; transform: translateY(-2px); box-shadow: none; }
    .elegant-table tbody td { border: none; color: #212529; padding: 14px 12px; }
    .elegant-btn { background: linear-gradient(135deg, #6f42c1, #5b2fb6); border: none; color:#fff; border-radius: 10px; padding: 10px 18px; transition: all .2s ease; font-weight: 600; }
    .elegant-btn:hover { transform: translateY(-1px); box-shadow: 0 20px 40px rgba(111,66,193,.18); color:#fff; }
    .elegant-form-control { background: #fff; border: 2px solid #dee2e6; color:#212529; border-radius: 10px; padding: 10px 14px; transition: all .2s ease; }
    .elegant-form-control:focus { border-color:#6f42c1; box-shadow: 0 0 0 .2rem rgba(111,66,193,.15); }
    .elegant-breadcrumb { background: #fff; border-radius: 12px; padding: 12px 18px; margin-bottom: 20px; border:1px solid #dee2e6; }
    .elegant-breadcrumb .breadcrumb {
        margin: 0;
        background: none;
    }
    .elegant-breadcrumb .breadcrumb-item a {
        color: #212529;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .elegant-breadcrumb .breadcrumb-item a:hover {
        color: #6f42c1;
    }
    .elegant-breadcrumb .breadcrumb-item.active {
        color: #6f42c1;
    }
    .elegant-title { color:#212529; text-shadow:none; font-size: 2rem; }
    .elegant-pagination { background:#fff; border-radius:12px; padding:16px; }
    .elegant-pagination .page-link { background:#fff; border:2px solid #dee2e6; color:#212529; border-radius:8px; }
    .elegant-pagination .page-link:hover { background:#f3eaff; border-color:#6f42c1; color:#6f42c1; transform: translateY(-2px); }
    .elegant-pagination .page-item.active .page-link { background:#6f42c1; color:#fff; border-color:#6f42c1; }
</style>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="elegant-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            @php
                $isAdmin = str_starts_with(request()->route()->getName(),'admin.');
                $prefix = $isAdmin ? 'admin' : 'kasir';
            @endphp
            <li class="breadcrumb-item"><a href="{{ route($prefix.'.transaksi.index') }}">Daftar Transaksi</a></li>
            <li class="breadcrumb-item active" aria-current="page">Riwayat Transaksi</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="elegant-title">Riwayat Transaksi</h1>
        @php
            $isAdmin = str_starts_with(request()->route()->getName(),'admin.');
            $prefix = $isAdmin ? 'admin' : 'kasir';
        @endphp
        <div class="d-flex gap-3">
            <a href="{{ route($prefix.'.transaksi.index') }}" class="btn elegant-btn">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
            </a>
            <a href="{{ route('dashboard') }}" class="btn elegant-btn">
                <i class="bi bi-house me-2"></i>Dashboard
            </a>
        </div>
    </div>

    <div class="card elegant-card mb-4">
        <div class="elegant-header">
            <h5 class="mb-0 text-white"><i class="bi bi-funnel me-2"></i>Filter Riwayat</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label text-white fw-bold">Dari Tanggal</label>
                    <input type="date" name="from" value="{{ $from }}" class="form-control elegant-form-control"/>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-white fw-bold">Sampai Tanggal</label>
                    <input type="date" name="to" value="{{ $to }}" class="form-control elegant-form-control"/>
                </div>
                <div class="col-md-4">
                    <button class="btn elegant-btn w-100">
                        <i class="bi bi-search me-2"></i>Terapkan Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card elegant-card">
        <div class="elegant-header">
            <h5 class="mb-0 text-white"><i class="bi bi-clock-history me-2"></i>Riwayat Transaksi (Sudah Dibayar)</h5>
        </div>
        <div class="table-responsive">
            <table class="table elegant-table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal Bayar</th>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td>{{ $rows->firstItem() + $loop->index }}</td>
                            <td>{{ optional(\Carbon\Carbon::parse($row->tanggal_bayar))->format('d/m/Y H:i') }}</td>
                            <td>{{ $row->kode_invoice }}</td>
                            <td>{{ $row->pelanggan->nama ?? '-' }}</td>
                            <td>Rp {{ number_format($row->total,0,',','.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-white py-5">
                                <i class="bi bi-inbox display-4 text-muted"></i>
                                <p class="mt-3 text-muted">Tidak ada data riwayat transaksi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="elegant-pagination">
            {{ $rows->links() }}
        </div>
    </div>
</div>
@endsection


