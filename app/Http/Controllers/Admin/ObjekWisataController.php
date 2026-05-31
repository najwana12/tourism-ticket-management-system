<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ObjekWisata;

class ObjekWisataController extends Controller
{
    public function index()
    {
        $objekWisata = ObjekWisata::latest()->paginate(10);
        return view('admin.objek-wisata', compact('objekWisata'));
    }

    public function create()
    {
        return view('admin.create-objek-wisata');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string',
            'harga_tiket' => 'required|numeric|min:0',
            'kapasitas_harian' => 'required|integer|min:1', // <-- TAMBAHKAN INI
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'jam_buka' => 'required',
            'jam_tutup' => 'required|after:jam_buka',
        ]);

        $gambar = null;
        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            $gambar = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/objek_wisata'), $gambar);
        }

        ObjekWisata::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'harga_tiket' => $request->harga_tiket,
            'kapasitas_harian' => $request->kapasitas_harian, // <-- TAMBAHKAN INI
            'gambar' => $gambar,
            'jam_buka' => $request->jam_buka,
            'jam_tutup' => $request->jam_tutup,
        ]);

        return redirect()->route('admin.objek-wisata')->with('success', 'Objek wisata berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $objekWisata = ObjekWisata::findOrFail($id);
        return view('admin.edit-objek-wisata', compact('objekWisata'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string',
            'harga_tiket' => 'required|numeric|min:0',
            'kapasitas_harian' => 'required|integer|min:1', // <-- TAMBAHKAN INI
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'jam_buka' => 'required',
            'jam_tutup' => 'required|after:jam_buka',
        ]);

        $objekWisata = ObjekWisata::findOrFail($id);
        $gambar = $objekWisata->gambar;

        if ($request->hasFile('gambar')) {
            // ... (logika upload dan hapus gambar lama)
        }

        // Pastikan Anda memperbarui kapasitas_harian
        $objekWisata->update($request->except('gambar') + ['gambar' => $gambar, 'kapasitas_harian' => $request->kapasitas_harian]); // <-- PASTIKAN KAPASITAS TERMASUK

        return redirect()->route('admin.objek-wisata')->with('success', 'Objek wisata berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $objekWisata = ObjekWisata::findOrFail($id);
        
        if ($objekWisata->gambar && file_exists(public_path('uploads/objek_wisata/' . $objekWisata->gambar))) {
            unlink(public_path('uploads/objek_wisata/' . $objekWisata->gambar));
        }
        
        $objekWisata->delete();
        
        return redirect()->route('admin.objek-wisata')->with('success', 'Objek wisata berhasil dihapus!');
    }
}