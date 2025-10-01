@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-success">Aktivitas Sistem</h2>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-success">Kembali ke Dashboard</a>
    </div>
    
    <!-- Tab Navigation -->
    <ul class="nav nav-tabs mb-4" id="activityTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $activityType == 'login' ? 'active' : '' }}" 
               href="{{ route('admin.activities.index', ['type' => 'login']) }}" 
               role="tab">
                <i class="fas fa-sign-in-alt me-2"></i>Aktivitas Log
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link {{ $activityType == 'transaksi' ? 'active' : '' }}" 
               href="{{ route('admin.activities.index', ['type' => 'transaksi']) }}" 
               role="tab">
                <i class="fas fa-shopping-cart me-2"></i>Aktivitas Transaksi
            </a>
        </li>
    </ul>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            @if($activityType == 'login')
            <!-- Tabel Aktivitas Log -->
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Event</th>
                        <th>User</th>
                        <th>Username</th>
                        <th>IP</th>
                        <th>User Agent</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activities as $a)
                    <tr>
                        <td>{{ $a->created_at }}</td>
                        <td><span class="badge {{ $a->event=='login'?'bg-success':'bg-secondary' }}">{{ $a->event }}</span></td>
                        <td>{{ optional($a->user)->nama }}</td>
                        <td>{{ $a->username }}</td>
                        <td>{{ $a->ip_address }}</td>
                        <td class="text-truncate" style="max-width:240px">{{ $a->user_agent }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <!-- Tabel Aktivitas Transaksi -->
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Invoice</th>
                        <th>Member</th>
                        <th>Outlet</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Kasir</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activities as $t)
                    <tr>
                        <td>{{ $t->tanggal }}</td>
                        <td><code>{{ $t->kode_invoice }}</code></td>
                        <td>{{ $t->member->nama }}</td>
                        <td>{{ $t->outlet->nama }}</td>
                        <td>
                            <span class="badge 
                                @if($t->status == 'baru') bg-primary
                                @elseif($t->status == 'proses') bg-warning
                                @elseif($t->status == 'selesai') bg-success
                                @elseif($t->status == 'diambil') bg-info
                                @else bg-secondary
                                @endif">
                                {{ ucfirst($t->status) }}
                            </span>
                        </td>
                        <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                        <td>{{ optional($t->user)->nama }}</td>
                        <td>
                            <a href="{{ route('admin.transaksi.show', $t->id) }}" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
        <div class="card-footer">{{ $activities->links() }}</div>
    </div>
</div>

<style>
.nav-tabs .nav-link {
    color: #198754;
    border: 1px solid transparent;
    border-top-left-radius: 0.375rem;
    border-top-right-radius: 0.375rem;
}

.nav-tabs .nav-link:hover {
    border-color: #e9ecef #e9ecef #dee2e6;
    color: #198754;
}

.nav-tabs .nav-link.active {
    color: #495057;
    background-color: #fff;
    border-color: #dee2e6 #dee2e6 #fff;
}
</style>
@endsection

