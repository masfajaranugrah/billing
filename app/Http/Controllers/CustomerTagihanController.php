<?php

namespace App\Http\Controllers;

use App\Models\CustomerTagihan;
use App\Models\Pelanggan;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CustomerTagihanController extends Controller
{
    public function update(Request $request, $id)
    {
        // Validasi file bukti pembayaran
        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        // Ambil pelanggan yang sedang login via guard 'customer'
        $pelanggan = Auth::guard('customer')->user();

        if (! $pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        // Ambil tagihan milik pelanggan yang login
        $tagihan = Tagihan::where('pelanggan_id', $pelanggan->id)->findOrFail($id);

        try {
            // Hapus file lama jika ada
            if ($tagihan->bukti_pembayaran && Storage::disk('public')->exists($tagihan->bukti_pembayaran)) {
                Storage::disk('public')->delete($tagihan->bukti_pembayaran);
            }

            // Simpan file baru
            $path = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

            // Update tagihan: simpan file & ubah status menunggu verifikasi
            $tagihan->update([
                'bukti_pembayaran' => $path,
                'status_pembayaran' => 'proses_verifikasi',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Bukti pembayaran berhasil diupload! Status menunggu verifikasi admin.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal upload: '.$e->getMessage(),
            ], 500);
        }
    }

    public function index()
    {
        // Ambil pelanggan yang sedang login via guard 'customer'
        $pelanggan = Auth::guard('customer')->user();

        if (! $pelanggan) {
            return redirect()->route('login')->with('warning', 'Silakan login terlebih dahulu.');
        }

        // Ambil tagihan pelanggan berdasarkan status tertentu
        $tagihans = Tagihan::with('pelanggan.user')
            ->where('pelanggan_id', $pelanggan->id)
            ->whereIn('status_pembayaran', ['proses_verifikasi', 'belum bayar'])
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        return view('content.apps.Customer.tagihan.tagihan', compact('tagihans'));
    }

    public function selesai()
    {
        // Ambil pelanggan yang sedang login via guard 'customer'
        $pelanggan = Auth::guard('customer')->user();

        if (! $pelanggan) {
            return redirect()->route('login')
                ->with('warning', 'Silakan login terlebih dahulu.');
        }

        // Ambil tagihan pelanggan dengan status 'lunas'
        $tagihans = Tagihan::with('pelanggan.user')
            ->where('pelanggan_id', $pelanggan->id)
            ->where('status_pembayaran', 'lunas')
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        return view('content.apps.Customer.tagihan.lunas-tagihan', compact('tagihans'));
    }

    public function getTagihanJson()
    {
        $pelanggan = Auth::guard('customer')->user();

        if (! $pelanggan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $tagihans = Tagihan::with('pelanggan.user')
            ->where('pelanggan_id', $pelanggan->id)
            ->whereIn('status_pembayaran', ['proses_verifikasi', 'belum bayar'])
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $tagihans,
        ]);
    }

    public function show($id)
    {
        $tagihan = CustomerTagihan::with('tagihan.paket')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('content.customer.tagihan.show', compact('tagihan'));
    }
}
