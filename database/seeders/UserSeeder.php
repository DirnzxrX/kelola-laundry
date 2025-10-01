<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          User::updateOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Admin Laundry',
                'password' => Hash::make('123456'),
                'id_outlet' => 1,
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['username' => 'kasir'],
            [
                'nama' => 'Kasir Satu',
                'password' => Hash::make('123456'),
                'id_outlet' => 1,
                'role' => 'kasir',
            ]
        );

        User::updateOrCreate(
            ['username' => 'owner'],
            [
                'nama' => 'Owner Laundry',
                'password' => Hash::make('123456'),
                'id_outlet' => null,
                'role' => 'owner',
            ]
        );
    }
}
