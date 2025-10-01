@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-success">Laporan Transaksi</h2>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-success">Kembali ke Dashboard</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-header" style="background:linear-gradient(90deg,#2e7d32,#1b5e20); color:white;">
            <strong>Generate Laporan</strong>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end mb-3">
                <div class="col-md-3">
                    <label class="form-label">Dari</label>
                    <input type="date" name="from" value="{{ $from }}" class="form-control"/>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sampai</label>
                    <input type="date" name="to" value="{{ $to }}" class="form-control"/>
                </div>
                <div class="col-md-6 d-flex gap-2">
                    <button class="btn btn-success">Terapkan</button>
                    @php
                        $prefix = str_starts_with(request()->route()->getName(),'kasir.') ? 'kasir' : 'owner';
                    @endphp
                    <a class="btn btn-outline-success" href="{{ route($prefix.'.laporan.pdf', ['from'=>request('from'),'to'=>request('to')]) }}">Download PDF</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Status</th>
                            <th>Dibayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $r)
                        <tr>
                            <td>{{ $r->tanggal }}</td>
                            <td>{{ $r->kode_invoice }}</td>
                            <td>{{ optional($r->member)->nama }}</td>
                            <td><span class="badge bg-success-subtle text-success">{{ $r->status }}</span></td>
                            <td>{{ $r->dibayar }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $rows->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection

