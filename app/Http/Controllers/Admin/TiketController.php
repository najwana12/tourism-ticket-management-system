<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tiket;
use App\Models\ObjekWisata;

class TiketController extends Controller
{
    public function index()
    {
        $tikets = Tiket::with(['pelanggan', 'objekWisata'])->latest()->paginate(10);
        return view('admin.tiket', compact('tikets'));
    }

    public function show($id)
    {
        $tiket = Tiket::with(['pelanggan', 'objekWisata'])->findOrFail($id);
        return view('admin.detail-tiket', compact('tiket'));
    }

    public function konfirmasi(Request $request, $id)
    {
        $tiket = Tiket::with('objekWisata')->findOrFail($id);

        // Jika sudah dibayar, stop
        if ($tiket->status == 'dibayar') {
            return redirect()->back()->with('warning', 'Tiket sudah dikonfirmasi sebelumnya.');
        }

        $objekWisata = $tiket->objekWisata;
        $tanggalKunjungan = $tiket->tanggal_kunjungan;
        $jumlahTiket = $tiket->jumlah_tiket;

        // Hitung tiket yang sudah dibayar untuk tanggal tersebut
        $tiketTerjualHariIni = Tiket::where('id_objek_wisata', $objekWisata->id_objek_wisata)
            ->whereDate('tanggal_kunjungan', $tanggalKunjungan)
            ->where('status', 'dibayar')
            ->sum('jumlah_tiket');

        // Hitung stok tersisa
        $stokTersedia = $objekWisata->kapasitas_harian - $tiketTerjualHariIni;

        // Cek apakah stok cukup
        if ($jumlahTiket > $stokTersedia) {
            return redirect()->back()->with('error', "Gagal Konfirmasi. Stok tersisa hanya {$stokTersedia}.");
        }

        // ================================
        // 🔥 INI BAGIAN PENTING (BARU DITAMBAHKAN)
        // ================================
        // Kurangi stok HARIAN berdasarkan jumlah tiket yang dibeli
        $objekWisata->kapasitas_harian = $objekWisata->kapasitas_harian - $jumlahTiket;
        $objekWisata->save();
        // ================================

        // Ubah status menjadi dibayar
        $tiket->update(['status' => 'dibayar']);

        return redirect()->back()->with('success', 'Tiket berhasil dikonfirmasi dan stok diperbarui.');
    }


    public function tolak(Request $request, $id)
    {
        $request->validate(['alasan_penolakan' => 'required|string']);
        
        $tiket = Tiket::with('objekWisata')->findOrFail($id);

        // Jika sebelumnya sudah dibayar → kembalikan stok
        if ($tiket->status == 'dibayar') {
            $objekWisata = $tiket->objekWisata;
            $objekWisata->kapasitas_harian += $tiket->jumlah_tiket;
            $objekWisata->save();
        }

        // Update status tiket
        $tiket->update([
            'status' => 'dibatalkan',
            'alasan_penolakan' => $request->alasan_penolakan,
        ]);

        return redirect()->back()->with('success', 'Tiket ditolak dan stok dikembalikan.');
    }

}