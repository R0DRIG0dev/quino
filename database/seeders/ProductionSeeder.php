<?php

namespace Database\Seeders;

use App\Models\Production;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productions = [
            [
                'name' => 'La Casa de Bernarda Alba',
                'capacity' => 78,
                'reserved' => 0,
                'audit' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Hamilton',
                'capacity' => 78,
                'reserved' => 6,
                'audit' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Esperando a Godot',
                'capacity' => 78,
                'reserved' => 2,
                'audit' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'El Avaro',
                'capacity' => 78,
                'reserved' => 0,
                'audit' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'La Vida es Sueño',
                'capacity' => 78,
                'reserved' => 0,
                'audit' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach($productions as $production){
            Production::Create($production);
        }
    }
}
