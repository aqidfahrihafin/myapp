<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use Illuminate\Http\Request;

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    public function index()
    {
        $tagihan = Tagihan::with(['santri.persentaseTagihan', 'jenis_tagihan',])->get();
        return response()->json($tagihan);
    }
     // PUT/PATCH /tagihan/{id}
    public function update(Request $request, $id)
    {
        // validasi input
        $request->validate([
            'jumlah_tagihan' => 'required|integer',
        ]);

        // cari tagihan berdasarkan id
        $tagihan = Tagihan::with('santri.persentaseTagihan')->findOrFail($id);
         $jumlahBayar = (int) $request->jumlah_tagihan;
        $jumlahTagihan = (int) $tagihan->jumlah_tagihan;

        // ambil potongan (%)
        $potongan = optional($tagihan->santri->persentaseTagihan)->potongan ?? 0;

        // hitung nominal setelah potongan
        $jumlahSetelahPotongan = $jumlahTagihan - ($jumlahTagihan * ($potongan / 100));

        // cek apakah jumlah_tagihan yang dikirim sama dengan jumlah di database
        if ($request->jumlah_tagihan == $jumlahSetelahPotongan) {
            $tagihan->status = 'Lunas'; // contoh ubah ke "lunas"
            $tagihan->save();

            return response()->json([
                'message' => 'Status tagihan berhasil diperbarui',
                'data' => $tagihan
            ]);
        }

        return response()->json([
            'message' => 'Jumlah tagihan tidak sesuai, status tidak diubah',
            'data' => $tagihan
        ], 400);
    }
}
