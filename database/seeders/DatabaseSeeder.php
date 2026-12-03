<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator SIMM',
            'email' => 'admin@simm.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->call([
            SuperAdminSeeder::class,
            KampusSeeder::class,
            MahasiswaSeeder::class,
            BidangSeeder::class,
            SeksiSeeder::class,
        ]);
    }
}