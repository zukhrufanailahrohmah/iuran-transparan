<?php

namespace App\Http\Controllers;

use App\Services\PaymentGateway;
use Illuminate\Http\Request;

class MidtransNotifikasiController extends Controller
{
    public function __invoke(Request $request, PaymentGateway $gateway)
    {
        return match ($gateway->terapkanNotifikasi($request->all())) {
            'ok'        => response()->json(['status' => 'ok']),
            'signature' => response()->json(['message' => 'Signature tidak valid'], 403),
            'jumlah'    => response()->json(['message' => 'Jumlah tidak cocok'], 422),
            default     => response()->json(['message' => 'Transaksi tidak ditemukan'], 404),
        };
    }
}