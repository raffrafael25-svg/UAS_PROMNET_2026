<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriStudio extends Model
{
    protected $table = 'kategori_studio';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    // Satu kategori memiliki banyak studio
    public function studio()
    {
        return $this->hasMany(Studio::class, 'kategori_studio_id');
    }
}