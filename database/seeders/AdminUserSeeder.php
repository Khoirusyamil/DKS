<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'khoirusyamilyahya23@gmail.com'], // cek apakah sudah ada admin
            [
                'name' => 'Khoirusyamil',
                'password' => Hash::make('admin'), // ubah sesuai kebutuhan
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'axo@gmail.com'],
            [
                'name' => 'Axo',
                'password' => Hash::make('12345678'),
                'role' => 'user',
            ]
        );
    }
}
