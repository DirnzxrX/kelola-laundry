<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
         $this->call([
            OutletSeeder::class,
            UserSeeder::class,
            MemberSeeder::class,
            PaketSeeder::class,
         ]);



        // Removed default test factory user to avoid conflicting with custom users schema
    }
}
