<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObjekWisata extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_objek_wisata';
    protected $fillable = ['nama', 'deskripsi', 'lokasi', 'harga_tiket', 'gambar', 'jam_buka', 'jam_tutup', 'kapasitas_harian']; // <-- TAMBAHKAN INI

    public function tikets()
    {
        return $this->hasMany(Tiket::class, 'id_objek_wisata');
    }
}