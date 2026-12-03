<?php

namespace Database\Seeders;

use App\Models\KategoriStudio;
use App\Models\Studio;
use Illuminate\Database\Seeder;

class StudioSeeder extends Seeder
{
    public function run(): void
    {
        $rehearsal = KategoriStudio::where('nama_kategori', 'Band Rehearsal')->first();
        $recording = KategoriStudio::where('nama_kategori', 'Recording & Mixing')->first();
        $podcast   = KategoriStudio::where('nama_kategori', 'Podcast & Dubbing')->first();

        Studio::create([
            'kategori_studio_id' => $rehearsal->id,
            'nama_studio'        => 'Studio A - Rock Arena',
            'kapasitas'          => 6,
            'fasilitas'          => 'Drum Tama Superstar, Marshall JCM900, Ampeg Bass, Keyboard Roland, AC',
            'harga_per_sesi'     => 85000,
            'stok_slot'          => 8,
        ]);

        Studio::create([
            'kategori_studio_id' => $recording->id,
            'nama_studio'        => 'Studio B - Pro Mastering Suite',
            'kapasitas'          => 4,
            'fasilitas'          => 'Pro Tools HD, Mic Neumann U87, Audio Interface Apollo X8, Operator',
            'harga_per_sesi'     => 250000,
            'stok_slot'          => 4,
        ]);

        Studio::create([
            'kategori_studio_id' => $podcast->id,
            'nama_studio'        => 'Studio C - PodCast Lounge',
            'kapasitas'          => 4,
            'fasilitas'          => '4 Mic Shure SM7B, Rodecaster Pro II, Kamera 4K, Lighting Softbox',
            'harga_per_sesi'     => 120000,
            'stok_slot'          => 0, // contoh status Habis
        ]);

        // Tambah 12 studio acak dari StudioFactory
        Studio::factory()->count(12)->create();
    }
}