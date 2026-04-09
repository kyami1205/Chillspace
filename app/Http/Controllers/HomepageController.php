<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Properti; // <-- Impor model
use App\Models\Fasilitas; // <-- Impor model

class HomepageController extends Controller
{
    public function index()
    {
        // Tampilkan beranda untuk semua pengguna (guest maupun auth).
        $topStays = Properti::where('type', 'stay')
                            ->with('fotoPropertis') // Ambil relasi foto
                            ->inRandomOrder()
                            ->take(3)
                            ->get();

        $topEvents = Properti::where('type', 'event')
                            ->with('fotoPropertis') // Ambil relasi foto
                            ->inRandomOrder()
                            ->take(3)
                            ->get();

        $fasilitas = Fasilitas::take(6)->get();

        // Ambil 6 properti acak yang punya foto untuk Galeri Footer
        $galleryPropertis = Properti::has('fotoPropertis')
                                    ->with('fotoPropertis')
                                    ->inRandomOrder()
                                    ->take(6)
                                    ->get();

        return view('homepage', compact('topStays', 'topEvents', 'fasilitas', 'galleryPropertis'));
    }
}