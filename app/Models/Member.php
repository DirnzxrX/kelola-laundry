<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        "nama",
        "alamat",
        "jenis_kelamin",
        "telepon",
    ];
    public function transaksis(){
        return $this->hasMany(Transaksi::class,"id_member");
    }
}
