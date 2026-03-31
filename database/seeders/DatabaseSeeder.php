<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun Admin
        User::create([
            'name'        => 'Administrator',
            'email'       => 'admin@perpustakaan.com',
            'password'    => Hash::make('password'),
            'role'        => 'admin',
            'member_code' => 'ADM001',
            'is_active'   => true,
        ]);

        // Buat akun Peminjam contoh
        User::create([
            'name'        => 'Budi Santoso',
            'email'       => 'budi@example.com',
            'password'    => Hash::make('password'),
            'role'        => 'peminjam',
            'phone'       => '08123456789',
            'member_code' => 'MBR001',
            'is_active'   => true,
        ]);

        // Buat Kategori
        $categories = [
            ['name' => 'Fiksi',        'slug' => 'fiksi'],
            ['name' => 'Non-Fiksi',    'slug' => 'non-fiksi'],
            ['name' => 'Sains',        'slug' => 'sains'],
            ['name' => 'Teknologi',    'slug' => 'teknologi'],
            ['name' => 'Sejarah',      'slug' => 'sejarah'],
            ['name' => 'Biografi',     'slug' => 'biografi'],
            ['name' => 'Anak-Anak',    'slug' => 'anak-anak'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
