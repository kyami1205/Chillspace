<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Properti;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index()
    {

        // Ambil data fasilitas dari database
        $fasilitas = Fasilitas::with(['propertis' => function($query) {
            $query->where('status', 'active');
        }])->get();
        
        // Kategorikan fasilitas
        $kategori = [
            'akomodasi' => $fasilitas->where('kategori', 'akomodasi'),
            'rekreasi' => $fasilitas->where('kategori', 'rekreasi'),
            'bisnis' => $fasilitas->where('kategori', 'bisnis'),
            'umum' => $fasilitas->where('kategori', 'umum')
        ];
        
        return view('facilities', compact('fasilitas', 'kategori'));
    }
    
    public function show($id)
    {
        $fasilitas = Fasilitas::with('propertis')->findOrFail($id);
        return view('facility-detail', compact('fasilitas'));
    }
}