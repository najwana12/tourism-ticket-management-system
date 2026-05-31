<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ObjekWisata;

class ObjekWisataController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $objekWisata = ObjekWisata::when($search, function ($query, $search) {
                return $query->where('nama', 'like', '%' . $search . '%')
                            ->orWhere('lokasi', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(9);

        return view('pelanggan.objek-wisata', compact('objekWisata', 'search'));
    }

    public function show($id)
    {
        $objekWisata = ObjekWisata::findOrFail($id);
        return view('pelanggan.detail-objek-wisata', compact('objekWisata'));
    }
}