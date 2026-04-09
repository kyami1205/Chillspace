<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hanya buat admin jika belum ada
        Admin::firstOrCreate([
            'email' => 'admin@chillspace.com',
        ], [
            'name' => 'Admin ChillSpace',
            'password' => Hash::make('admin123456'), // Ubah password ini!
            'phone_number' => '08123456789',
        ]);
    }
}
