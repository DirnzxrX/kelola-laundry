@extends('layouts.app')

@section('content')
<style>
    .elegant-card { background:#fff; border:1px solid #dee2e6; border-radius:14px; box-shadow:0 10px 25px rgba(111,66,193,.08); color:#212529; }
    .elegant-header { background: linear-gradient(135deg, #6f42c1, #5b2fb6); border-radius:14px 14px 0 0; padding:20px 24px; border:none; }
    .elegant-table { background:transparent; color:#212529; }
    .elegant-table thead th { background:#f3eaff; color:#6f42c1; border:none; font-weight:600; text-transform:uppercase; letter-spacing:1px; font-size:12px; }
    .elegant-table tbody tr { background:transparent; border-bottom:1px solid #dee2e6; transition: background-color .2s ease, transform .2s ease; }
    .elegant-table tbody tr:hover { background:#f3eaff; transform: translateY(-2px); box-shadow:none; }
    .elegant-table tbody td { border:none; color:#212529; padding:14px 12px; }
    .elegant-btn { background: linear-gradient(135deg, #6f42c1, #5b2fb6); border:none; color:#fff; border-radius:10px; padding:10px 18px; transition: all .2s ease; font-weight:600; }
    .elegant-btn:hover { transform: translateY(-1px); box-shadow: 0 20px 40px rgba(111,66,193,.18); color:#fff; }
    .elegant-btn-success {
        background: linear-gradient(135deg, #2d2d2d 0%, #404040 100%);
        border: 2px solid #666666;
    }
    .elegant-btn-success:hover {
        background: linear-gradient(135deg, #404040 0%, #555555 100%);
    }
    .elegant-breadcrumb {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        border-radius: 15px;
        padding: 15px 25px;
        margin-bottom: 25px;
    }
    .elegant-breadcrumb .breadcrumb {
        margin: 0;
        background: none;
    }
    .elegant-breadcrumb .breadcrumb-item a {
        color: #ffffff;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    .elegant-breadcrumb .breadcrumb-item a:hover {
        color: #cccccc;
    }
    .elegant-breadcrumb .breadcrumb-item.active {
        color: #cccccc;
    }
    .elegant-title {
        color: #ffffff;
        font-weight: 700;
        font-size: 2.5rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }
    .elegant-badge {
        border-radius: 20px;
        padding: 8px 16px;
        font-weight: 600;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .elegant-info-section { background:#fff; border:1px solid #dee2e6; border-radius:14px; padding:25px; margin-bottom:20px; }
    .elegant-info-title { color:#212529; font-weight:700; font-size:1.2rem; margin-bottom:20px; text-transform:uppercase; letter-spacing:1px; border-bottom:3px solid #6f42c1; padding-bottom:8px; }
    .elegant-label { color:#212529; font-weight:600; margin-bottom:8px; }
    .elegant-value { color:#212529; font-size:1.05rem; margin-bottom:12px; }
    .elegant-total-section { background:#fff; border:1px solid #dee2e6; border-radius:14px; padding:25px; }
    .elegant-total-row { display:flex; justify-content:space-between; margin:12px 0; padding:8px 0; border-bottom:1px solid #dee2e6; }
    .elegant-total-row.final { font-weight:700; font-size:1.2rem; color:#212529; border-top:2px solid #cdb4ff; padding-top:15px; margin-top:20px; background:#f3eaff; border-radius:10px; padding:15px 20px; }
    .elegant-status-badge { display:inline-block; padding:8px 16px; border-radius:20px; font-weight:600; font-size:11px; text-transform:uppercase; letter-spacing:1px; }
    .status-baru { background:#e7f1ff; color:#0b63ce; }
    .status-proses { background:#fff3cd; color:#9a7b00; }
    .status-selesai { background:#e6ffec; color:#2b8a3e; }
    .status-diambil { background:#e3fafc; color:#0b7285; }
    .payment-dibayar { background:#e6ffec; color:#2b8a3e; }
    .payment-belum_dibayar { background:#fff5f5; color:#c92a2a; }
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
            <li class="breadcrumb-item active" aria-current="page">Detail Transaksi</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="elegant-title">Detail Transaksi</h1>
        <div class="d-flex gap-3">
            <a href="{{ url()->previous() }}" class="btn elegant-btn">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Informasi Transaksi -->
            <div class="elegant-info-section">
                <h5 class="elegant-info-title"><i class="bi bi-info-circle me-2"></i>Informasi Transaksi</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="elegant-label">Kode Invoice</label>
                        <p class="elegant-value">{{ $transaksi->kode_invoice }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="elegant-label">Tanggal Transaksi</label>
                        <p class="elegant-value">{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="elegant-label">Batas Waktu</label>
                        <p class="elegant-value {{ \Carbon\Carbon::parse($transaksi->batas_waktu)->isPast() ? 'text-danger' : 'text-muted' }}">
                            {{ \Carbon\Carbon::parse($transaksi->batas_waktu)->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="elegant-label">Status</label>
                        <p class="elegant-value">
                            <span class="elegant-status-badge status-{{ $transaksi->status }}">
                                {{ ucfirst($transaksi->status) }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="elegant-label">Pembayaran</label>
                        <p class="elegant-value">
                            <span class="elegant-status-badge payment-{{ $transaksi->dibayar }}">
                                {{ $transaksi->dibayar === 'dibayar' ? 'Dibayar' : 'Belum Dibayar' }}
                            </span>
                            @if($transaksi->tanggal_bayar)
                                <br><small class="text-muted">Bayar: {{ \Carbon\Carbon::parse($transaksi->tanggal_bayar)->format('d/m/Y H:i') }}</small>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="elegant-label">Kasir</label>
                        <p class="elegant-value">{{ $transaksi->user->name ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Detail Item -->
            <div class="card elegant-card">
                <div class="elegant-header">
                    <h5 class="mb-0 text-white"><i class="bi bi-list-ul me-2"></i>Detail Item</h5>
                </div>
                <div class="table-responsive">
                    <table class="table elegant-table mb-0">
                        <thead>
                            <tr>
                                <th>Paket</th>
                                <th>Jenis</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->detailTransaksis as $detail)
                                <tr>
                                    <td>{{ $detail->paket->nama_paket }}</td>
                                    <td>{{ $detail->paket->jenis }}</td>
                                    <td>{{ $detail->quantity }}</td>
                                    <td>Rp {{ number_format($detail->paket->harga, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($detail->quantity * $detail->paket->harga, 0, ',', '.') }}</td>
                                    <td>{{ $detail->keterangan ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Informasi Pelanggan -->
            <div class="elegant-info-section">
                <h5 class="elegant-info-title"><i class="bi bi-person me-2"></i>Informasi Pelanggan</h5>
                <div class="mb-3">
                    <label class="elegant-label">Nama</label>
                    <p class="elegant-value">{{ $transaksi->pelanggan->nama ?? '-' }}</p>
                </div>
                <div class="mb-3">
                    <label class="elegant-label">Alamat</label>
                    <p class="elegant-value">{{ $transaksi->pelanggan->alamat ?? '-' }}</p>
                </div>
                <div class="mb-3">
                    <label class="elegant-label">Telepon</label>
                    <p class="elegant-value">{{ $transaksi->pelanggan->tlp ?? '-' }}</p>
                </div>
            </div>

            <!-- Rincian Pembayaran -->
            <div class="elegant-total-section">
                <h5 class="elegant-info-title"><i class="bi bi-calculator me-2"></i>Rincian Pembayaran</h5>
                <div class="elegant-total-row">
                    <span>Subtotal:</span>
                    <span>Rp {{ number_format($transaksi->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($transaksi->biaya_tambahan > 0)
                    <div class="elegant-total-row">
                        <span>Biaya Tambahan:</span>
                        <span>+ Rp {{ number_format($transaksi->biaya_tambahan, 0, ',', '.') }}</span>
                    </div>
                @endif
                @if($transaksi->diskon > 0)
                    <div class="elegant-total-row">
                        <span>Diskon ({{ $transaksi->diskon }}%):</span>
                        <span>- Rp {{ number_format(($transaksi->diskon / 100) * $transaksi->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endif
                @if($transaksi->pajak > 0)
                    <div class="elegant-total-row">
                        <span>Pajak ({{ $transaksi->pajak }}%):</span>
                        <span>+ Rp {{ number_format(($transaksi->pajak / 100) * ($transaksi->subtotal - (($transaksi->diskon / 100) * $transaksi->subtotal)), 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="elegant-total-row final">
                    <span>TOTAL:</span>
                    <span>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
</script>
@endsection
