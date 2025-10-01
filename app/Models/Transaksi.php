<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
      protected $fillable = [
        'id_outlet',
        'kode_invoice',
        'id_member',
        'tanggal',
        'batas_waktu',
        'tanggal_bayar',
        'biaya_tambahan',
        'diskon',
        'pajak',
        'status',
        'dibayar',
        'id_user',
    ];
      public function outlet()
    {
        return $this->belongsTo(Outlet::class, 'id_outlet');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'id_member');
    }

    // Alias agar kode lama yang menyebut pelanggan tetap bekerja
    public function pelanggan()
    {
        return $this->belongsTo(Member::class, 'id_member');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi');
    }

    // Akses cepat paket pertama terkait transaksi (untuk ringkasan di dashboard)
    public function getPaketAttribute()
    {
        return $this->detailTransaksis->first()?->paket;
    }

    // Hitung subtotal dari detail (qty * harga)
    public function getSubtotalAttribute()
    {
        return $this->detailTransaksis->sum(function ($d) {
            $harga = $d->paket->harga ?? 0;
            return ($d->quantity ?? 0) * $harga;
        });
    }

    // Hitung total (subtotal + biaya_tambahan - diskon% + pajak%)
    public function getTotalAttribute()
    {
        $subtotal = $this->subtotal;
        $biayaTambahan = (float) ($this->biaya_tambahan ?? 0);
        $diskonPersen = (float) ($this->diskon ?? 0);
        $pajakPersen = (float) ($this->pajak ?? 0);
        $setelahDiskon = $subtotal - ($diskonPersen / 100) * $subtotal;
        $setelahPajak  = $setelahDiskon + ($pajakPersen / 100) * $setelahDiskon;
        return $setelahPajak + $biayaTambahan;
    }
}
