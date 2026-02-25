<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Film;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first(); // Tomamos el primer usuario como auditor

        Film::create([
            'name' => 'El Viaje Infinito',
            'duration' => 120,
            'capacity' => 100,
            'regular_price' => 25.50,
            'is_free' => '0',
            'audit' => $user->id,
        ]);

        Film::create([
            'name' => 'Aventura Espacial',
            'duration' => 95,
            'capacity' => 80,
            'regular_price' => 0.00,
            'is_free' => '1',
            'audit' => $user->id,
        ]);

        Film::create([
            'name' => 'La Última Fortaleza',
            'duration' => 140,
            'capacity' => 150,
            'regular_price' => 30.00,
            'is_free' => '0',
            'audit' => $user->id,
        ]);

        Film::create([
            'name' => 'Comedia Urbana',
            'duration' => 105,
            'capacity' => 90,
            'regular_price' => 18.75,
            'is_free' => '0',
            'audit' => $user->id,
        ]);

        Film::create([
            'name' => 'Documental Natural',
            'duration' => 85,
            'capacity' => 60,
            'regular_price' => 0.00,
            'is_free' => '1',
            'audit' => $user->id,
        ]);
    }
}
