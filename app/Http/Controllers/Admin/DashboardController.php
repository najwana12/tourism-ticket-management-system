<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tiket;
use App\Models\Pelanggan;
use App\Models\ObjekWisata;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan = Pelanggan::count();
        $totalObjekWisata = ObjekWisata::count();
        $totalTiket = Tiket::count();
        $totalPendapatan = Tiket::where('status', 'dibayar')->sum('total_harga');
        
        $tiketPending = Tiket::where('status', 'pending')->count();
        $tiketDibayar = Tiket::where('status', 'dibayar')->count();
        $tiketDibatalkan = Tiket::where('status', 'dibatalkan')->count();
        
        return view('admin.dashboard', compact(
            'totalPelanggan', 
            'totalObjekWisata', 
            'totalTiket', 
            'totalPendapatan',
            'tiketPending',
            'tiketDibayar',
            'tiketDibatalkan'
        ));
    }

        public function profil()
    {
        $user = Auth::guard('admin')->user();
        return view('admin.profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::guard('admin')->user();
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins,email,'.$user->id_admin.',id_admin',
            'no_telepon' => 'required|string|max:15',
        ]);

        $user->update($request->only('nama', 'email', 'no_telepon'));

        if ($request->filled('password')) {
            $request->validate(['password' => 'required|string|min:6|confirmed']);
            $user->update(['password' => bcrypt($request->password)]);
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function pelanggan()
    {
        $pelanggan = Pelanggan::latest()->paginate(10);
        return view('admin.pelanggan', compact('pelanggan'));
    }

    public function laporan()
    {
        $laporanBulanan = Tiket::select(
                DB::raw('MONTH(tanggal_kunjungan) as bulan'),
                DB::raw('YEAR(tanggal_kunjungan) as tahun'),
                DB::raw('COUNT(id_tiket) as total_tiket'),
                DB::raw('SUM(total_harga) as total_pendapatan')
            )
            ->where('status', 'dibayar')
            ->groupBy(DB::raw('YEAR(tanggal_kunjungan)'), DB::raw('MONTH(tanggal_kunjungan)'))
            ->orderBy(DB::raw('YEAR(tanggal_kunjungan)'), 'desc')
            ->orderBy(DB::raw('MONTH(tanggal_kunjungan)'), 'desc')
            ->get();
        
        $laporanObjekWisata = Tiket::select(
                'objek_wisatas.nama',
                DB::raw('COUNT(tikets.id_tiket) as total_tiket'),
                DB::raw('SUM(tikets.total_harga) as total_pendapatan')
            )
            ->join('objek_wisatas', 'tikets.id_objek_wisata', '=', 'objek_wisatas.id_objek_wisata')
            ->where('tikets.status', 'dibayar')
            ->groupBy('objek_wisatas.id_objek_wisata', 'objek_wisatas.nama')
            ->orderBy('total_pendapatan', 'desc')
            ->get();
        
        return view('admin.laporan', compact('laporanBulanan', 'laporanObjekWisata'));
    }
}