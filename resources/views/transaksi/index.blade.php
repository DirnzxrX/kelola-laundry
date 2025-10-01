@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary-color: #6f42c1;
        --primary-dark: #5b2fb6;
        --secondary-color: #6f42c1;
        --accent-color: #f3eaff;
        --success-color: #49c76a;
        --warning-color: #ffc107;
        --danger-color: #e35d6a;
        --light-bg: #ffffff;
        --dark-bg: #212529;
        --text-dark: #212529;
        --text-light: #6c757d;
        --border-color: #dee2e6;
        --shadow: 0 10px 25px rgba(111,66,193,0.15);
        --shadow-lg: 0 20px 40px rgba(111,66,193,0.18);
    }
    
    /* Remove page-level body overrides to use layout background */
    /* body background removed */
    
    .modern-card {
        background: #ffffff;
        backdrop-filter: blur(6px);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        box-shadow: var(--shadow);
        color: var(--text-dark);
        transition: all 0.3s ease;
    }
    
    .modern-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }
    
    .modern-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border-radius: 14px 14px 0 0;
        padding: 20px 24px;
        border: none;
        color: white;
    }
    
    .modern-table thead th {
        background: var(--accent-color);
        color: var(--primary-color);
        border: none;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 12px;
        padding: 14px 12px;
    }
    
    .modern-table tbody tr {
        background: transparent;
        border-bottom: 1px solid var(--border-color);
        transition: background-color 0.2s ease, transform 0.2s ease;
    }
    
    .modern-table tbody tr:hover {
        background: var(--accent-color);
        transform: translateY(-2px);
        box-shadow: none;
    }
    
    .modern-table tbody td {
        border: none;
        color: var(--text-dark);
        padding: 14px 12px;
        font-weight: 500;
    }
    
    .modern-btn {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border: none;
        color: white;
        border-radius: 10px;
        padding: 10px 18px;
        transition: all 0.2s ease;
        font-weight: 600;
        box-shadow: var(--shadow);
    }
    
    .modern-btn:hover {
        transform: translateY(-1px);
        box-shadow: var(--shadow-lg);
        color: white;
    }
    
    .modern-btn-success { background: linear-gradient(135deg, #49c76a, #2f9e44); }
    .modern-btn-success:hover { background: linear-gradient(135deg, #43b964, #2b8a3e); }
    
    .modern-form-control {
        background: #ffffff;
        border: 2px solid var(--border-color);
        color: var(--text-dark);
        border-radius: 10px;
        padding: 10px 14px;
        transition: all 0.2s ease;
    }
    
    .modern-form-control:focus {
        background: white;
        border-color: var(--primary-color);
        color: var(--text-dark);
        box-shadow: 0 0 0 0.2rem rgba(111,66,193,0.15);
    }
    
    .modern-select {
        background: #ffffff;
        border: 2px solid var(--border-color);
        color: var(--text-dark);
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 12px;
    }
    
    .modern-select:focus { border-color: var(--primary-color); }
    
    .modern-breadcrumb {
        background: #ffffff;
        border-radius: 12px;
        padding: 12px 18px;
        margin-bottom: 20px;
        border: 1px solid var(--border-color);
    }
    
    .modern-breadcrumb .breadcrumb {
        margin: 0;
        background: none;
    }
    
    .modern-breadcrumb .breadcrumb-item a {
        color: var(--primary-color);
        text-decoration: none;
        transition: color 0.3s ease;
        font-weight: 500;
    }
    
    .modern-breadcrumb .breadcrumb-item a:hover {
        color: var(--primary-dark);
    }
    
    .modern-breadcrumb .breadcrumb-item.active {
        color: var(--text-light);
    }
    
    .modern-title { color: var(--text-dark); text-shadow: none; font-size: 2rem; }
    
    .modern-badge {
        border-radius: 20px;
        padding: 8px 16px;
        font-weight: 600;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .modern-select {
        background: rgba(255, 255, 255, 0.9);
        border: 2px solid var(--border-color);
        color: var(--text-dark);
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 12px;
        backdrop-filter: blur(5px);
    }
    
    .modern-select:focus {
        background: white;
        border-color: var(--primary-color);
        color: var(--text-dark);
    }
    
    .modern-pagination {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 16px;
        padding: 20px;
        backdrop-filter: blur(10px);
    }
    
    .modern-pagination .page-link {
        background: white;
        border: 2px solid var(--border-color);
        color: var(--text-dark);
        border-radius: 10px;
        margin: 0 4px;
        transition: all 0.3s ease;
        font-weight: 500;
    }
    
    .modern-pagination .page-link:hover {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
        transform: translateY(-2px);
    }
    
    .modern-pagination .page-item.active .page-link {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        border-color: var(--primary-color);
        color: white;
    }
    
    .modern-alert { background: #ffffff; border: 2px solid var(--border-color); border-radius: 12px; }
    .modern-alert-success { border-color: #2b8a3e; background: #e6ffec; }
    .modern-alert-danger { border-color: #c92a2a; background: #fff5f5; }
    
    .status-baru { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white; }
    .status-proses { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; }
    .status-selesai { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; }
    .status-diambil { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; }
    .payment-dibayar { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; }
    .payment-belum_dibayar { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; }
</style>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="modern-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Daftar Transaksi</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="modern-title">Daftar Transaksi</h1>
        @php
            $isAdmin = str_starts_with(request()->route()->getName(),'admin.');
            $prefix = $isAdmin ? 'admin' : 'kasir';
        @endphp
        <div class="d-flex gap-3">
            <a href="{{ route($prefix.'.transaksi.create') }}" class="btn modern-btn modern-btn-success">
                <i class="bi bi-plus-circle me-2"></i>Tambah Transaksi
            </a>
            <a href="{{ route($prefix.'.transaksi.history') }}" class="btn modern-btn">
                <i class="bi bi-clock-history me-2"></i>Riwayat
            </a>
            <a href="{{ route('dashboard') }}" class="btn modern-btn">
                <i class="bi bi-house me-2"></i>Dashboard
            </a>
        </div>
    </div>

    <div class="card modern-card mb-4">
        <div class="modern-header">
            <h5 class="mb-0 text-white"><i class="bi bi-funnel me-2"></i>Filter Transaksi</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Dari Tanggal</label>
                    <input type="date" name="from" value="{{ $from }}" class="form-control modern-form-control"/>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Sampai Tanggal</label>
                    <input type="date" name="to" value="{{ $to }}" class="form-control modern-form-control"/>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select modern-select">
                        <option value="">Semua Status</option>
                        @foreach(['baru','proses','selesai','diambil'] as $s)
                            <option value="{{ $s }}" @selected($status===$s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Pembayaran</label>
                    <select name="dibayar" class="form-select modern-select">
                        <option value="">Semua</option>
                        @foreach(['belum_dibayar'=>'Belum','dibayar'=>'Dibayar'] as $k=>$v)
                            <option value="{{ $k }}" @selected($dibayar===$k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn modern-btn modern-btn-success w-100">
                        <i class="bi bi-search me-2"></i>Terapkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card modern-card">
        <div class="modern-header">
            <h5 class="mb-0 text-white"><i class="bi bi-list-ul me-2"></i>Data Transaksi</h5>
        </div>
        <div class="table-responsive">
            <table class="table modern-table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Outlet</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Batas Waktu</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td>{{ $rows->firstItem() + $loop->index }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y H:i') }}</td>
                            <td>
                                <strong>{{ $row->kode_invoice }}</strong>
                                @if($row->tanggal_bayar)
                                    <br><small class="text-muted">Bayar: {{ \Carbon\Carbon::parse($row->tanggal_bayar)->format('d/m/Y H:i') }}</small>
                                @endif
                            </td>
                            <td>{{ $row->pelanggan->nama ?? '-' }}</td>
                            <td>{{ $row->outlet->nama ?? '-' }}</td>
                            <td>
                                <select class="modern-select status-select" data-id="{{ $row->id }}" style="min-width: 100px;">
                                    <option value="baru" {{ $row->status === 'baru' ? 'selected' : '' }}>Baru</option>
                                    <option value="proses" {{ $row->status === 'proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="selesai" {{ $row->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="diambil" {{ $row->status === 'diambil' ? 'selected' : '' }}>Diambil</option>
                                </select>
                            </td>
                            <td>
                                <select class="modern-select payment-select" data-id="{{ $row->id }}" style="min-width: 120px;">
                                    <option value="belum_dibayar" {{ $row->dibayar === 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                                    <option value="dibayar" {{ $row->dibayar === 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                                </select>
                            </td>
                            <td>
                                <small class="{{ \Carbon\Carbon::parse($row->batas_waktu)->isPast() ? 'text-danger' : 'text-muted' }}">
                                    {{ \Carbon\Carbon::parse($row->batas_waktu)->format('d/m/Y H:i') }}
                                </small>
                            </td>
                            <td>
                                <strong>Rp {{ number_format($row->total,0,',','.') }}</strong>
                                @if($row->biaya_tambahan > 0 || $row->diskon > 0 || $row->pajak > 0)
                                    <br><small class="text-muted">
                                        @if($row->biaya_tambahan > 0) +{{ number_format($row->biaya_tambahan,0,',','.') }} @endif
                                        @if($row->diskon > 0) -{{ $row->diskon }}% @endif
                                        @if($row->pajak > 0) +{{ $row->pajak }}% @endif
                                    </small>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn modern-btn btn-sm" onclick="viewDetail({{ $row->id }})" title="Lihat Detail" style="padding: 8px 12px;">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn modern-btn modern-btn-success btn-sm" onclick="printInvoice({{ $row->id }})" title="Cetak Invoice" style="padding: 8px 12px;">
                                        <i class="bi bi-printer"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="bi bi-inbox display-4 text-muted"></i>
                                <p class="mt-3 text-muted">Tidak ada data transaksi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="modern-pagination">
            {{ $rows->links() }}
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle status update
    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', function() {
            const transaksiId = this.dataset.id;
            const newStatus = this.value;
            
            updateStatus(transaksiId, newStatus);
        });
    });
    
    // Handle payment update
    document.querySelectorAll('.payment-select').forEach(select => {
        select.addEventListener('change', function() {
            const transaksiId = this.dataset.id;
            const newPayment = this.value;
            
            updatePayment(transaksiId, newPayment);
        });
    });
});

function updateStatus(transaksiId, status) {
    @php
        $isAdmin = str_starts_with(request()->route()->getName(),'admin.');
        $prefix = $isAdmin ? 'admin' : 'kasir';
    @endphp
    fetch(`/{{ $prefix }}/transaksi/${transaksiId}/status`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
        } else {
            showAlert('error', 'Gagal mengupdate status');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('error', 'Terjadi kesalahan');
    });
}

function updatePayment(transaksiId, dibayar) {
    @php
        $isAdmin = str_starts_with(request()->route()->getName(),'admin.');
        $prefix = $isAdmin ? 'admin' : 'kasir';
    @endphp
    fetch(`/{{ $prefix }}/transaksi/${transaksiId}/payment`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ dibayar: dibayar })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            // Reload page to show updated payment date
            if (dibayar === 'dibayar') {
                setTimeout(() => location.reload(), 1000);
            }
        } else {
            showAlert('error', 'Gagal mengupdate pembayaran');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('error', 'Terjadi kesalahan');
    });
}

function viewDetail(transaksiId) {
    @php
        $isAdmin = str_starts_with(request()->route()->getName(),'admin.');
        $prefix = $isAdmin ? 'admin' : 'kasir';
    @endphp
    window.open(`/{{ $prefix }}/transaksi/${transaksiId}`, '_blank');
}

function printInvoice(transaksiId) {
    @php
        $isAdmin = str_starts_with(request()->route()->getName(),'admin.');
        $prefix = $isAdmin ? 'admin' : 'kasir';
    @endphp
    window.open(`/{{ $prefix }}/transaksi/${transaksiId}/print`, '_blank');
}

function showAlert(type, message) {
    const alertClass = type === 'success' ? 'modern-alert-success' : 'modern-alert-danger';
    const alertHtml = `
        <div class="modern-alert ${alertClass} alert-dismissible fade show position-fixed" 
             style="top: 20px; right: 20px; z-index: 9999; min-width: 300px; border-radius: 16px;">
            <div class="d-flex align-items-center">
                <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-3"></i>
                <span>${message}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', alertHtml);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        const alert = document.querySelector('.modern-alert');
        if (alert) {
            alert.remove();
        }
    }, 3000);
}
</script>
@endsection


