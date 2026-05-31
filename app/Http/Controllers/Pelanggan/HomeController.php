<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ObjekWisata;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $objekWisata = ObjekWisata::latest()->take(6)->get();
        
        // <--- AWAL TAMBAHAN: Ambil data user yang login --->
        $user = Auth::guard('pelanggan')->user(); // Ini akan berisi data user jika sudah login, atau null jika belum
        // <--- AKHIR TAMBAHAN --->
        
        return view('pelanggan.home', compact('objekWisata', 'user'));
    }

    public function dashboard()
    {
        $user = Auth::guard('pelanggan')->user();
        $tiketPending = $user->tikets()->where('status', 'pending')->count();
        $tiketDibayar = $user->tikets()->where('status', 'dibayar')->count();
        $totalTransaksi = $user->tikets()->count();
        
        return view('pelanggan.dashboard', compact('user', 'tiketPending', 'tiketDibayar', 'totalTransaksi'));
    }

    public function profil()
    {
        $user = Auth::guard('pelanggan')->user();
        return view('pelanggan.profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::guard('pelanggan')->user();
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:pelanggans,email,'.$user->id_pelanggan.',id_pelanggan',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:15',
        ]);

        $user->update($request->only('nama', 'email', 'alamat', 'no_telepon'));

        if ($request->filled('password')) {
            $request->validate(['password' => 'required|string|min:6|confirmed']);
            $user->update(['password' => bcrypt($request->password)]);
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}