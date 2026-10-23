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
        $adminEmail = env('ADMIN_EMAIL', 'admin@kelurahan.test');
        $adminPassword = env('ADMIN_PASSWORD', 'Admin12345');

        $wargaEmail = env('WARGA_EMAIL', 'warga@kelurahan.test');
        $wargaPassword = env('WARGA_PASSWORD', 'Warga12345');

        // Akun Admin
        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'nama' => 'Administrator Kelurahan',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
            ]
        );

        // Akun Warga Demo
        User::updateOrCreate(
            ['email' => $wargaEmail],
            [
                'nama' => 'Warga Demo',
                'password' => Hash::make($wargaPassword),
                'role' => 'warga',
            ]
        );
    }
}
