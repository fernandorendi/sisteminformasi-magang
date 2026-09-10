<?php

namespace Database\Seeders;

use App\Models\Kampus;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $kampus = Kampus::first();

        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'mahasiswa@simm.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        Mahasiswa::create([
            'user_id' => $user->id,
            'kampus_id' => $kampus->id,
            'nim' => '2141720001',
            'prodi' => 'Teknik Informatika',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Mawar No. 10, Magetan',
        ]);
    }
}