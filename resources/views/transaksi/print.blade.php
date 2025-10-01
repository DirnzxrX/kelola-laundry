<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $transaksi->kode_invoice }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #6f42c1 0%, #5b2fb6 100%);
            color: #ffffff;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: #1f1333;
            border: 2px solid rgba(255,255,255,.12);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.35);
        }
        .header { text-align: center; border-bottom: 3px solid rgba(255,255,255,.15); padding-bottom: 30px; margin-bottom: 40px; background: linear-gradient(135deg, rgba(255,255,255,.04), rgba(255,255,255,.02)); border-radius: 15px; padding: 30px; }
        .header h1 { color: #ffffff; margin: 0; font-size: 32px; font-weight: 700; letter-spacing: 2px; text-shadow: 0 2px 6px rgba(0,0,0,.35); }
        .header p { margin: 8px 0; color: #e4d9ff; font-size: 14px; }
        .invoice-info { display: flex; justify-content: space-between; margin-bottom: 40px; gap: 30px; }
        .invoice-info .left, .invoice-info .right { width: 48%; background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.12); border-radius: 15px; padding: 25px; }
        .info-section h3 { color: #ffffff; margin-bottom: 15px; font-size: 18px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid rgba(255,255,255,.15); padding-bottom: 10px; }
        .info-section p { margin: 8px 0; color: #f1eaff; font-size: 14px; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
        .items-table th, .items-table td { border: 1px solid rgba(255,255,255,.1); padding: 15px; text-align: left; }
        .items-table th { background: rgba(255,255,255,.06); color: #e9ddff; text-transform: uppercase; letter-spacing: 1px; font-size: 12px; }
        .items-table tr:nth-child(even) { background: rgba(255,255,255,.03); }
        .items-table tr:hover { background: rgba(255,255,255,.07); }
        .total-section { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.12); padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
        .total-row { display: flex; justify-content: space-between; margin: 12px 0; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,.12); color: #f7f4ff; }
        .total-row.final { font-weight: 700; font-size: 20px; color: #fff; border-top: 3px solid rgba(255,255,255,.25); padding-top: 15px; margin-top: 20px; background: linear-gradient(135deg, rgba(255,255,255,.06), rgba(255,255,255,.03)); border-radius: 10px; padding: 20px; }
        .status-badge, .payment-badge { display:inline-block; padding: 8px 16px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .status-baru { background: linear-gradient(135deg, #8bb9ff, #4f89e8); color:#0b2248; }
        .status-proses { background: linear-gradient(135deg, #ffe08a, #e0b000); color:#3d3000; }
        .status-selesai { background: linear-gradient(135deg, #a2f5b5, #49c76a); color:#08361a; }
        .status-diambil { background: linear-gradient(135deg, #b6f2f7, #69c9d3); color:#053840; }
        .payment-dibayar { background: linear-gradient(135deg, #a2f5b5, #49c76a); color:#08361a; }
        .payment-belum_dibayar { background: linear-gradient(135deg, #ffc2c2, #e57373); color:#4a0808; }
        .footer { margin-top: 40px; text-align: center; color: #e4d9ff; font-size: 12px; background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.12); border-radius: 15px; padding: 20px; }
        @media print {
            body { margin: 0; padding: 0; background: white; color:black; }
            .invoice-container { border: none; box-shadow: none; background: white; color: black; }
            .header { background: #f8f9fa; color: black; }
            .header h1 { color: #6f42c1; }
            .header p { color: #666; }
            .invoice-info .left, .invoice-info .right { background: #f8f9fa; color: black; }
            .info-section h3 { color: #6f42c1; }
            .info-section p { color: #333; }
            .items-table { background: white; }
            .items-table th { background: #f3eaff; color: #6f42c1; }
            .items-table td { color: #333; }
            .total-section { background: #f8f9fa; color: black; }
            .total-row { color: #333; }
            .total-row.final { background: #ede4ff; color: #5b2fb6; }
            .footer { background: #f8f9fa; color: #666; }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="header">
            <h1>LAUNDRY APP</h1>
            <p>Layanan Laundry Profesional</p>
            <p>Jl. Condet, Jakarta | Telp: (021) 1234-5678</p>
        </div>

        <div class="invoice-info">
            <div class="left">
                <div class="info-section">
                    <h3>Informasi Pelanggan</h3>
                    <p><strong>Nama:</strong> {{ $transaksi->pelanggan->nama ?? '-' }}</p>
                    <p><strong>Alamat:</strong> {{ $transaksi->pelanggan->alamat ?? '-' }}</p>
                    <p><strong>Telepon:</strong> {{ $transaksi->pelanggan->tlp ?? '-' }}</p>
                </div>
            </div>
            <div class="right">
                <div class="info-section">
                    <h3>Informasi Transaksi</h3>
                    <p><strong>Invoice:</strong> {{ $transaksi->kode_invoice }}</p>
                    <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d/m/Y H:i') }}</p>
                    <p><strong>Batas Waktu:</strong> {{ \Carbon\Carbon::parse($transaksi->batas_waktu)->format('d/m/Y H:i') }}</p>
                    <p><strong>Status:</strong> 
                        <span class="status-badge status-{{ $transaksi->status }}">
                            {{ ucfirst($transaksi->status) }}
                        </span>
                    </p>
                    <p><strong>Pembayaran:</strong> 
                        <span class="payment-badge payment-{{ $transaksi->dibayar }}">
                            {{ $transaksi->dibayar === 'dibayar' ? 'Dibayar' : 'Belum Dibayar' }}
                        </span>
                    </p>
                    @if($transaksi->tanggal_bayar)
                        <p><strong>Tanggal Bayar:</strong> {{ \Carbon\Carbon::parse($transaksi->tanggal_bayar)->format('d/m/Y H:i') }}</p>
                    @endif
                </div>
            </div>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Paket</th>
                    <th>Jenis</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->detailTransaksis as $index => $detail)
                    <tr>
                        <td>{{ $index + 1 }}</td>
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

        <div class="total-section">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($transaksi->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($transaksi->biaya_tambahan > 0)
                <div class="total-row">
                    <span>Biaya Tambahan:</span>
                    <span>+ Rp {{ number_format($transaksi->biaya_tambahan, 0, ',', '.') }}</span>
                </div>
            @endif
            @if($transaksi->diskon > 0)
                <div class="total-row">
                    <span>Diskon ({{ $transaksi->diskon }}%):</span>
                    <span>- Rp {{ number_format(($transaksi->diskon / 100) * $transaksi->subtotal, 0, ',', '.') }}</span>
                </div>
            @endif
            @if($transaksi->pajak > 0)
                <div class="total-row">
                    <span>Pajak ({{ $transaksi->pajak }}%):</span>
                    <span>+ Rp {{ number_format(($transaksi->pajak / 100) * ($transaksi->subtotal - (($transaksi->diskon / 100) * $transaksi->subtotal)), 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="total-row final">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="footer">
            <p>Terima kasih telah mempercayai layanan kami!</p>
            <p>Cetak pada: {{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
