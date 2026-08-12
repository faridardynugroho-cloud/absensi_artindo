<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@artindo.test'],
            [
                'name' => 'Admin Artindo',
                'nohp' => '081234567890',
                'jabatan' => 'Supervisor',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'aktif',
                'reset_password' => false,
                'email_verified_at' => now(),
            ]
        );
    }
}