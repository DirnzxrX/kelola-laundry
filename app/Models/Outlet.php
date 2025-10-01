<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    protected $fillable = [
        "nama",
        "alamat",
        "telepon",
    ];
    
    // Relasi ke User
    public function users()
    {
        return $this->hasMany(User::class, 'id_outlet');
    }

    // Relasi ke Paket
    public function pakets()
    {
        return $this->hasMany(Paket::class, 'id_outlet');
    }

    // Relasi ke Transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_outlet');
    }
}
