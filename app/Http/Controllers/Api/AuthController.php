<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function loginMem(Request $request)
    {
        $request->validate([
            'nomer_id' => 'required|exists:pelanggans,nomer_id',
        ]);

        $pelanggan = Pelanggan::where('nomer_id', $request->nomer_id)->first();

        // Buat token API untuk Android
        $token = $pelanggan->createToken('pelanggan_app')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => [
                'id' => $pelanggan->id,
                'nama_lengkap' => $pelanggan->nama_lengkap,
                'no_whatsapp' => $pelanggan->no_whatsapp,
                'nomer_id' => $pelanggan->nomer_id,
                'paket_id' => $pelanggan->paket_id,
                'paket_id' => $pelanggan->paket_id,
                'kabupaten' => $pelanggan->kabupaten,
                'foto_ktp_url' => $pelanggan->foto_ktp_url,
            ],
        ]);
    }
}
