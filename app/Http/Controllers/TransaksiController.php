<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Member;
use App\Models\Paket;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeForRoleList(['admin','kasir']);
        
        $user = Auth::user();
        
        $q = Transaksi::with(['pelanggan', 'detailTransaksis.paket', 'outlet', 'user'])
            ->when($request->query('status'), fn($qr,$v)=>$qr->where('status',$v))
            ->when($request->query('dibayar'), fn($qr,$v)=>$qr->where('dibayar',$v))
            ->when($request->query('from'), fn($qr,$v)=>$qr->whereDate('tanggal','>=',$v))
            ->when($request->query('to'), fn($qr,$v)=>$qr->whereDate('tanggal','<=',$v))
            ->when($request->query('outlet'), fn($qr,$v)=>$qr->where('id_outlet',$v))
            ->when($user->role === 'kasir', fn($qr)=>$qr->where('id_outlet', $user->id_outlet))
            ->orderByDesc('tanggal');

        $rows = $q->paginate(15)->withQueryString();
        
        return view('transaksi.index', [
            'rows' => $rows,
            'from' => $request->query('from'),
            'to' => $request->query('to'),
            'status' => $request->query('status'),
            'dibayar' => $request->query('dibayar'),
            'outlet' => $request->query('outlet'),
        ]);
    }

    public function history(Request $request)
    {
        $this->authorizeForRoleList(['admin','kasir']);
        $q = Transaksi::with(['pelanggan','detailTransaksis.paket'])
            ->where('dibayar','dibayar')
            ->when($request->query('from'), fn($qr,$v)=>$qr->whereDate('tanggal_bayar','>=',$v))
            ->when($request->query('to'), fn($qr,$v)=>$qr->whereDate('tanggal_bayar','<=',$v))
            ->orderByDesc('tanggal_bayar');

        $rows = $q->paginate(15)->withQueryString();
        return view('transaksi.history', [
            'rows' => $rows,
            'from' => $request->query('from'),
            'to' => $request->query('to'),
        ]);
    }
    public function create()
    {
        $this->authorizeForRoleList(['admin','kasir']);
        return view('transaksi.create', [
            'members' => Member::all(),
            'pakets' => Paket::all(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeForRoleList(['admin','kasir']);
        $validated = $request->validate([
            'id_member' => 'required|exists:members,id',
            'items' => 'required|array|min:1',
            'items.*.id_paket' => 'required|exists:pakets,id',
            'items.*.quantity' => 'required|numeric|min:0.1',
            'items.*.keterangan' => 'nullable|string|max:255',
            'batas_waktu' => 'required|date|after:now',
            'biaya_tambahan' => 'nullable|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'pajak' => 'nullable|numeric|min:0|max:100',
        ], [
            'id_member.required' => 'Pilih pelanggan terlebih dahulu',
            'id_member.exists' => 'Pelanggan yang dipilih tidak valid',
            'items.required' => 'Minimal harus ada 1 item',
            'items.min' => 'Minimal harus ada 1 item',
            'items.*.id_paket.required' => 'Pilih paket untuk setiap item',
            'items.*.id_paket.exists' => 'Paket yang dipilih tidak valid',
            'items.*.quantity.required' => 'Masukkan jumlah untuk setiap item',
            'items.*.quantity.numeric' => 'Jumlah harus berupa angka',
            'items.*.quantity.min' => 'Jumlah minimal 0.1',
            'batas_waktu.required' => 'Masukkan batas waktu',
            'batas_waktu.date' => 'Format tanggal tidak valid',
            'batas_waktu.after' => 'Batas waktu harus setelah waktu sekarang',
            'biaya_tambahan.numeric' => 'Biaya tambahan harus berupa angka',
            'biaya_tambahan.min' => 'Biaya tambahan tidak boleh negatif',
            'diskon.numeric' => 'Diskon harus berupa angka',
            'diskon.min' => 'Diskon tidak boleh negatif',
            'diskon.max' => 'Diskon maksimal 100%',
            'pajak.numeric' => 'Pajak harus berupa angka',
            'pajak.min' => 'Pajak tidak boleh negatif',
            'pajak.max' => 'Pajak maksimal 100%',
        ]);

        $user = Auth::user();
        $transaksi = Transaksi::create([
            'id_outlet' => $user->id_outlet ?? 1,
            'kode_invoice' => 'INV-'.Str::upper(Str::random(8)),
            'id_member' => $validated['id_member'],
            'tanggal' => now(),
            'batas_waktu' => $validated['batas_waktu'],
            'biaya_tambahan' => $validated['biaya_tambahan'] ?? 0,
            'diskon' => $validated['diskon'] ?? 0,
            'pajak' => $validated['pajak'] ?? 0,
            'status' => 'baru',
            'dibayar' => 'belum_dibayar',
            'id_user' => $user->id,
        ]);

        foreach ($validated['items'] as $item) {
            DetailTransaksi::create([
                'id_transaksi' => $transaksi->id,
                'id_paket' => $item['id_paket'],
                'quantity' => $item['quantity'],
                'keterangan' => $item['keterangan'] ?? null,
            ]);
        }

        return redirect()->route('dashboard')->with('success','Transaksi berhasil dibuat');
    }

    public function updateStatus(Request $request, $id)
    {
        $this->authorizeForRoleList(['admin','kasir']);
        
        $validated = $request->validate([
            'status' => 'required|in:baru,proses,selesai,diambil'
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Status transaksi berhasil diupdate',
            'status' => $transaksi->status
        ]);
    }

    public function updatePayment(Request $request, $id)
    {
        $this->authorizeForRoleList(['admin','kasir']);
        
        $validated = $request->validate([
            'dibayar' => 'required|in:belum_dibayar,dibayar'
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $updateData = ['dibayar' => $validated['dibayar']];
        
        // Jika status dibayar, set tanggal_bayar
        if ($validated['dibayar'] === 'dibayar') {
            $updateData['tanggal_bayar'] = now();
        } else {
            $updateData['tanggal_bayar'] = null;
        }
        
        $transaksi->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Status pembayaran berhasil diupdate',
            'dibayar' => $transaksi->dibayar,
            'tanggal_bayar' => $transaksi->tanggal_bayar
        ]);
    }

    public function show($id)
    {
        $this->authorizeForRoleList(['admin','kasir']);
        
        $transaksi = Transaksi::with(['pelanggan', 'detailTransaksis.paket', 'outlet', 'user'])
            ->findOrFail($id);
            
        return view('transaksi.show', compact('transaksi'));
    }

    public function print($id)
    {
        $this->authorizeForRoleList(['admin','kasir']);
        
        $transaksi = Transaksi::with(['pelanggan', 'detailTransaksis.paket', 'outlet', 'user'])
            ->findOrFail($id);
            
        return view('transaksi.print', compact('transaksi'));
    }

    private function authorizeForRole(string $role): void
    {
        if (!Auth::check() || Auth::user()->role !== $role) {
            abort(403);
        }
    }

    private function authorizeForRoleList(array $roles): void
    {
        if (!Auth::check() || !in_array(Auth::user()->role, $roles, true)) {
            abort(403);
        }
    }
}

