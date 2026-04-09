<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show($id)
    {
        $pembayaran = Pembayaran::with('reservasi.properti')->findOrFail($id);
        return view('payment.show', compact('pembayaran'));
    }
}
