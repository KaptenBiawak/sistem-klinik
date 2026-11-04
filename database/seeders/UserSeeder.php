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
            'name'     => 'Dr. Endar',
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

        // Dokter 1
        $dokterUser = User::where('email', 'dokter@klinik.com')->first();
        \App\Models\Dokter::create([
            'user_id'   => $dokterUser->id,
            'nama'      => 'Dr. Endar',
            'spesialis' => 'Dokter Umum',
            'no_sip'    => 'SIP-001-2026',
            'no_telp'   => '081234567890',
        ]);

        // Dokter 2
        $dokter2 = User::create([
            'name'     => 'Dr. Rita',
            'email'    => 'dokter2@klinik.com',
            'password' => Hash::make('password'),
            'role'     => 'dokter',
        ]);
        \App\Models\Dokter::create([
            'user_id'   => $dokter2->id,
            'nama'      => 'Dr. Rita',
            'spesialis' => 'Dokter Umum',
            'no_sip'    => 'SIP-002-2026',
            'no_telp'   => '081234567891',
        ]);

        // Dokter 3
        $dokter3 = User::create([
            'name'     => 'Dr. Dian',
            'email'    => 'dokter3@klinik.com',
            'password' => Hash::make('password'),
            'role'     => 'dokter',
        ]);
        \App\Models\Dokter::create([
            'user_id'   => $dokter3->id,
            'nama'      => 'Dr. Dian',
            'spesialis' => 'Dokter Anak',
            'no_sip'    => 'SIP-003-2026',
            'no_telp'   => '081234567892',
        ]);
    }
}