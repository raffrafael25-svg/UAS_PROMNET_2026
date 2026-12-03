<?php

namespace Database\Factories;

use App\Models\KategoriStudio;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudioFactory extends Factory
{
    public function definition(): array
    {
        $awalan = fake()->randomElement(['Studio', 'Ruang', 'Arena', 'Lounge']);
        $tema = fake()->randomElement(['Harmoni', 'Rhythm', 'Echo', 'Groove', 'Tempo', 'Bassline', 'Melody', 'Vibe']);

        return [
            'kategori_studio_id' => KategoriStudio::inRandomOrder()->value('id'),
            'nama_studio'        => $awalan . ' ' . $tema . ' ' . fake()->numberBetween(1, 20),
            'kapasitas'          => fake()->numberBetween(3, 8),
            'fasilitas'          => fake()->randomElement([
                'Drum Pearl, Ampli Marshall, Bass Ampeg, 2 Mic Shure SM58, AC',
                'Audio Interface Focusrite, Mic Condenser Neumann, Monitor Yamaha HS8',
                '4 Mic Shure SM7B, Rodecaster Pro, Lighting Softbox, Meja Podcast',
                'Keyboard Roland Juno, Gitar Fender Strat, Mixer 12 Channel, Peredam Akustik',
            ]),
            'harga_per_sesi'     => fake()->randomElement([65000, 85000, 110000, 150000, 220000]),
            'stok_slot'          => fake()->numberBetween(0, 10),
            'gambar'             => null,
        ];
    }
}