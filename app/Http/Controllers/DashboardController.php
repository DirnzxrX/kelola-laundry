<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Outlet;
use App\Models\Paket;
use App\Models\User;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // data umum
        $totalOutlet = Outlet::count();
        $totalPaket  = Paket::count();
        $totalUser   = User::count();
        $transaksis  = Transaksi::with(['pelanggan', 'detailTransaksis.paket'])
                        ->latest()
                        ->take(5)
                        ->get();

        if ($user->role == 'admin') {
            return view('dashboard.admin', compact(
                'user', 'totalOutlet', 'totalPaket', 'totalUser', 'transaksis'
            ));
        } elseif ($user->role == 'kasir') {
            return view('dashboard.kasir', compact(
                'user', 'totalOutlet', 'totalPaket', 'totalUser', 'transaksis'
            ));
        } else {
            return view('dashboard.owner', compact(
                'user', 'totalOutlet', 'totalPaket', 'totalUser', 'transaksis'
            ));
        }
    }
}
