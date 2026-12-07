<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        Promo::create([
            'kode_promo'    => 'JAMMING10',
            'diskon_persen' => 10,
            'aktif'         => true,
        ]);

        Promo::create([
            'kode_promo'    => 'MAHASISWA20',
            'diskon_persen' => 20,
            'aktif'         => true,
        ]);
    }
}