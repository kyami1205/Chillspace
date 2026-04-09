<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
    public function run()
    {
        $items = [
            ['name' => 'Wi-Fi', 'icon' => 'wifi'],
            ['name' => 'Kolam Renang', 'icon' => 'swimming-pool'],
            ['name' => 'AC', 'icon' => 'snowflake'],
            ['name' => 'Parkir Gratis', 'icon' => 'parking'],
            ['name' => 'Restoran', 'icon' => 'utensils'],
            ['name' => 'Resepsionis 24 Jam', 'icon' => 'concierge-bell'],
            ['name' => 'Gym', 'icon' => 'dumbbell'],
            ['name' => 'Spa', 'icon' => 'spa'],
        ];

        foreach ($items as $item) {
            Fasilitas::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}
