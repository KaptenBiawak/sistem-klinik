<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasienAuthController extends Controller
{
    public function showRegister()
    {
        return view('pasien.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6|confirmed',
            'nik'           => 'required|string|unique:pasiens,nik',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required|string',
            'no_telp'       => 'nullable|string|max:15',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'pasien',
        ]);

        $prefix = 'RM';
        $count  = Pasien::count() + 1;
        $no_rm  = $prefix . str_pad($count, 5, '0', STR_PAD_LEFT);

        Pasien::create([
            'user_id'       => $user->id,
            'no_rm'         => $no_rm,
            'nama'          => $request->name,
            'nik'           => $request->nik,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat'        => $request->alamat,
            'no_telp'       => $request->no_telp,
        ]);

        Auth::login($user);

        return redirect()->route('pasien.dashboard')->with('success', 'Registrasi berhasil! Selamat datang.');
    }
}