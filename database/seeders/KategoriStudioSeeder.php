<?php

namespace Database\Seeders;

use App\Models\KategoriStudio;
use Illuminate\Database\Seeder;

class KategoriStudioSeeder extends Seeder
{
    public function run(): void
    {
        $daftarKategori = [
            ['nama_kategori' => 'Band Rehearsal', 'deskripsi' => 'Ruang latihan band akustik kedap suara.'],
            ['nama_kategori' => 'Recording & Mixing', 'deskripsi' => 'Ruang rekaman multitrack dengan operator.'],
            ['nama_kategori' => 'Podcast & Dubbing', 'deskripsi' => 'Ruang siaran podcast dan voice over.'],
            ['nama_kategori' => 'VIP Jamming Lounge', 'deskripsi' => 'Studio luas dengan peralatan flagship.'],
            ['nama_kategori' => 'Acoustic Solo Room', 'deskripsi' => 'Ruang latihan vokal dan instrumen solo.'],
        ];

        foreach ($daftarKategori as $item) {
            KategoriStudio::create($item);
        }
    }
}