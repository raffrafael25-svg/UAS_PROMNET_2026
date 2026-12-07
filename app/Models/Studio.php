<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{
    use HasFactory;

    protected $table = 'studio';

    protected $fillable = [
        'kategori_studio_id',
        'nama_studio',
        'kapasitas',
        'fasilitas',
        'harga_per_sesi',
        'stok_slot',
        'gambar',
    ];

    // Setiap studio dimiliki oleh satu kategori
    public function kategori()
    {
        return $this->belongsTo(KategoriStudio::class, 'kategori_studio_id');
    }

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar) {
            return asset('storage/' . $this->gambar);
        }

        return 'https://placehold.co/600x360/1e1b4b/ffffff?text=' . urlencode($this->nama_studio);
    }

        public function detailReservasi()
    {
        return $this->hasMany(DetailReservasi::class, 'studio_id');
    }
}