<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showPelangganRegisterForm()
    {
        return view('auth.pelanggan-register');
    }

    public function pelangganRegister(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:pelanggans,email',
            'password' => 'required|string|min:6|confirmed',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:15',
        ]);

        Pelanggan::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
        ]);

        return redirect()->route('pelanggan.login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}