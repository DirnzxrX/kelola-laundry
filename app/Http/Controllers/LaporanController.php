<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->query('from');
        $to = $request->query('to');

        $query = Transaksi::with(['member','detailTransaksis.paket']);
        if ($from) $query->whereDate('tanggal','>=',$from);
        if ($to) $query->whereDate('tanggal','<=',$to);

        $rows = $query->orderByDesc('tanggal')->paginate(20);
        return view('laporan.index', compact('rows','from','to'));
    }

    public function pdf(Request $request)
    {
        $from = $request->query('from');
        $to = $request->query('to');
        $query = Transaksi::with(['member','detailTransaksis.paket']);
        if ($from) $query->whereDate('tanggal','>=',$from);
        if ($to) $query->whereDate('tanggal','<=',$to);
        $rows = $query->orderByDesc('tanggal')->get();

        $pdf = Pdf::loadView('laporan.pdf', [
            'rows' => $rows,
            'from' => $from,
            'to' => $to,
        ])->setPaper('a4','portrait');

        // Improve compatibility for some environments
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);

        // Use streamDownload to avoid header/output buffering issues
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'laporan-transaksi.pdf', [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }
}

