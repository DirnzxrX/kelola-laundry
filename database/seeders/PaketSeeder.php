<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Paket;
class PaketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Paket::create([
            'id_outlet' => '1',
            'jenis'=> 'kiloan',
            'nama_paket'=> 'cuci kiloan',
            'harga'=> '7000',
     ]);
        Paket::create([
            'id_outlet' => '1',
            'jenis' => 'selimut',
            'nama_paket'=> 'cuci selimut',
            'harga'=> '15000',
       ]);
    }
}
