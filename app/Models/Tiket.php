<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_tiket';
    protected $fillable = [
        'id_pelanggan',
        'id_objek_wisata',
        'tanggal_kunjungan',
        'jumlah_tiket',
        'total_harga',
        'status',
        'bukti_pembayaran',
        'alasan_penolakan',
        'invoice_number',
        'ticket_code',
        'payment_method_id'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function objekWisata()
    {
        return $this->belongsTo(ObjekWisata::class, 'id_objek_wisata');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }
}