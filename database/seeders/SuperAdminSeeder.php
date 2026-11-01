<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'superadmin@simm.test'],
            ['name' => 'Super Admin TIK', 'password' => Hash::make('password'), 'role' => 'super_admin', 'email_verified_at' => now()]
        );

        User::firstOrCreate(
            ['email' => 'admin@simm.test'],
            ['name' => 'Admin IKP', 'password' => Hash::make('password'), 'role' => 'admin', 'email_verified_at' => now()]
        );
    }
}