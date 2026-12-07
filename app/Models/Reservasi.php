<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $fillable = [
        'kode_booking',
        'user_id',
        'tanggal_booking',
        'jam_mulai',
        'catatan',
        'kode_promo',
        'diskon',
        'total_harga',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detail()
    {
        return $this->hasMany(DetailReservasi::class, 'reservasi_id');
    }
}