<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Klinik',
            'email'    => 'admin@klinik.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Dr. Budi Santoso',
            'email'    => 'dokter@klinik.com',
            'password' => Hash::make('password'),
            'role'     => 'dokter',
        ]);

        User::create([
            'name'     => 'Kasir Klinik',
            'email'    => 'kasir@klinik.com',
            'password' => Hash::make('password'),
            'role'     => 'kasir',
        ]);

        User::create([
            'name'     => 'Apoteker Klinik',
            'email'    => 'apoteker@klinik.com',
            'password' => Hash::make('password'),
            'role'     => 'apoteker',
        ]);
        $dokterUser = User::where('email', 'dokter@klinik.com')->first();

        \App\Models\Dokter::create([
        'user_id'   => $dokterUser->id,
         'nama'     => 'Dr. Budi Santoso',
        'spesialis' => 'Dokter Umum',
        'no_sip'    => 'SIP-001-2026',
        'no_telp'   => '081234567890',
]);

        
    }
}