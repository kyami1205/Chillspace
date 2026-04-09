<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Properti;
use App\Models\Fasilitas;
use App\Models\FotoProperti;

class PropertiSeeder extends Seeder
{
    public function run(): void
    {
        // Buat fasilitas dulu
        $wifi = Fasilitas::firstOrCreate(['name' => 'WiFi']);
        $pool = Fasilitas::firstOrCreate(['name' => 'Kolam Renang']);
        $ac = Fasilitas::firstOrCreate(['name' => 'AC']);
        $restaurant = Fasilitas::firstOrCreate(['name' => 'Restoran']);

        // Buat properti stay
        $villa = Properti::create([
            'name' => 'Villa Sejuk Puncak',
            'address' => 'Jl. Raya Puncak KM 77, Bogor',
            'description' => 'Villa mewah dengan pemandangan pegunungan yang indah. Cocok untuk liburan keluarga atau gathering.',
            'type' => 'stay',
            'price_per_night' => 1200000,
            'capacity' => 8,
            'mitra_id' => 1, // Asumsi ada user dengan ID 1
        ]);

        // Attach fasilitas
        $villa->fasilitas()->attach([$wifi->id, $pool->id, $ac->id]);

        // Buat foto untuk villa
        FotoProperti::create([
            'properti_id' => $villa->id,
            'photo_url' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80',
            'is_cover' => true,
        ]);

        // Buat properti event
        $ballroom = Properti::create([
            'name' => 'Grand Ballroom Jakarta',
            'address' => 'Jl. Sudirman No. 1, Jakarta Pusat',
            'description' => 'Ballroom mewah untuk acara pernikahan, seminar, dan gathering perusahaan.',
            'type' => 'event',
            'price_per_hour' => 5000000,
            'capacity' => 200,
            'mitra_id' => 1,
        ]);

        // Attach fasilitas
        $ballroom->fasilitas()->attach([$wifi->id, $ac->id, $restaurant->id]);

        // Buat foto untuk ballroom
        FotoProperti::create([
            'properti_id' => $ballroom->id,
            'photo_url' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80',
            'is_cover' => true,
        ]);
    }
}