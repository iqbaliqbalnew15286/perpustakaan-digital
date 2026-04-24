<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin Users
        $admins = [
            [
                'name' => 'Admin Perpustakaan',
                'email' => 'admin@perpustakaan.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Jl. Perpustakaan No. 1, Jakarta Pusat',
            ],
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@perpustakaan.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '081234567891',
                'address' => 'Jl. Admin No. 1, Jakarta Selatan',
            ],
        ];

        foreach ($admins as $admin) {
            User::create($admin);
        }

        // Create Member Users
        $members = [
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '081234567801',
                'address' => 'Jl. Melati No. 10, Jakarta Barat',
            ],
            [
                'name' => 'Siti Rahayu',
                'email' => 'siti@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '081234567802',
                'address' => 'Jl. Mawar No. 25, Jakarta Selatan',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '081234567803',
                'address' => 'Jl. Dahlia No. 5, Jakarta Timur',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '081234567804',
                'address' => 'Jl. Anggrek No. 15, Jakarta Utara',
            ],
            [
                'name' => 'Eko Prasetyo',
                'email' => 'eko@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '081234567805',
                'address' => 'Jl. Kamboja No. 8, Jakarta Pusat',
            ],
            [
                'name' => 'Fitriani',
                'email' => 'fitri@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '081234567806',
                'address' => 'Jl. Lavender No. 12, Bekasi',
            ],
            [
                'name' => 'Gunawan',
                'email' => 'gunawan@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '081234567807',
                'address' => 'Jl. Kenanga No. 30, Depok',
            ],
            [
                'name' => 'Hani Putri',
                'email' => 'hani@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '081234567808',
                'address' => 'Jl. Jasmine No. 7, Tangerang',
            ],
            [
                'name' => 'Indra Wijaya',
                'email' => 'indra@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '081234567809',
                'address' => 'Jl. Tulip No. 18, Jakarta Selatan',
            ],
            [
                'name' => 'Jasmine Angel',
                'email' => 'jasmine@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '081234567810',
                'address' => 'Jl. Sakura No. 22, Jakarta Timur',
            ],
        ];

        foreach ($members as $member) {
            User::create($member);
        }
    }
}

