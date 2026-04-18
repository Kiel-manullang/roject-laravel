<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Account
        User::create([
            'name' => 'Admin Restoran Horas',
            'email' => 'admin@horas.com',
            'phone' => '081234567890',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'address' => 'Jl. Restoran Horas No. 1, Jakarta',
            'is_verified' => true,
            'email_verified_at' => now(),
        ]);

        // Demo User Account
        User::create([
            'name' => 'John Doe',
            'email' => 'user@gmail.com',
            'phone' => '081234567891',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'address' => 'Jl. Customer No. 123, Jakarta',
            'is_verified' => true,
            'email_verified_at' => now(),
        ]);

        // Demo User 2
        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@gmail.com',
            'phone' => '081234567892',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'address' => 'Jl. Pelanggan No. 456, Bogor',
            'is_verified' => true,
            'email_verified_at' => now(),
        ]);
    }
}