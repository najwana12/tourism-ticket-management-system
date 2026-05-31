<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pelanggan extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_pelanggan';
    protected $fillable = ['nama', 'email', 'password', 'alamat', 'no_telepon'];
    protected $hidden = ['password', 'remember_token'];

    public function tikets()
    {
        return $this->hasMany(Tiket::class, 'id_pelanggan');
    }
}