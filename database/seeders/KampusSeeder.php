<?php

namespace Database\Seeders;

use App\Models\Kampus;
use Illuminate\Database\Seeder;

class KampusSeeder extends Seeder
{
    public function run(): void
    {
        Kampus::insert([
            [
                'nama_kampus' => 'Universitas Teknologi Nusantara',
                'alamat' => 'Jl. Pendidikan No. 1',
                'kota' => 'Magetan',
                'telepon' => '0351-123456',
                'email' => 'info@utn.ac.id',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kampus' => 'Politeknik Negeri Madiun',
                'alamat' => 'Jl. Serayu No. 84',
                'kota' => 'Madiun',
                'telepon' => '0351-654321',
                'email' => 'info@pnm.ac.id',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}