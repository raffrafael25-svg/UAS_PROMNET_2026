<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin SoundWave',
            'email'    => 'admin@soundwave.test',
            'password' => 'password',
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Raka Musisi',
            'email'    => 'user@soundwave.test',
            'password' => 'password',
            'role'     => 'user',
        ]);
    }
}