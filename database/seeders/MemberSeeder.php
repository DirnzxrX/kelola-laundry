<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Member;
class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Member::create([
            'nama' => 'Astut Gaming',
            'alamat' => 'Jalan Makasar',
            'jenis_kelamin'=> 'L',
            'telepon'=> '098977584543',
        ]);
    }
}
