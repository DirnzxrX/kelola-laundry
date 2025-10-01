<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body{ font-family: DejaVu Sans, sans-serif; }
        h2{ color:#6f42c1; margin-bottom:8px; }
        .muted{ color:#666; font-size:12px; }
        table{ width:100%; border-collapse: collapse; margin-top:12px; }
        th,td{ border:1px solid #ddd; padding:6px 8px; font-size:12px; }
        th{ background:#f3eaff; color:#5b2fb6; }
    </style>
    <title>Laporan Transaksi</title>
    </head>
<body>
    <h2>Laporan Transaksi</h2>
    <div class="muted">Periode: {{ $from ?? '-' }} s/d {{ $to ?? '-' }}</div>
    <table>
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
                <td>{{ $r->status }}</td>
                <td>{{ $r->dibayar }}</td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

