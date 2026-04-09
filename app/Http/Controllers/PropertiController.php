<?php

namespace App\Http\Controllers;

use App\Models\Properti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PropertiController extends Controller
{
    public function show($id)
    {
        Log::info('PropertiController@show called', ['id' => $id]);
        $properti = Properti::with(['fasilitas', 'fotoPropertis'])->findOrFail($id);
        return view('properti.show', compact('properti'));
    }
}
