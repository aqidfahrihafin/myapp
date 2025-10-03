<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Santri;
use Illuminate\Support\Facades\DB;

class SantriSearchController extends Controller
{
    // Menampilkan form pencarian santri
    public function index()
    {
        return view('pages.pencarian_santri');
    }

    // Proses pencarian santri berdasarkan NIS atau NIK
    public function search(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
        ]);

        $identifier = $request->input('identifier');

        $santri = Santri::where('nis', $identifier)
                        ->orWhere('nik', $identifier)
                        ->first();

        if (!$santri) {
            return redirect()->route('santri.index')->with('error', 'Data tidak ditemukan.');
        }

        // Simpan NIS dan foto ke session
        session([
            'nis_terpilih' => $santri->nis,
            'foto_santri' => $santri->image
        ]);

        return redirect()->route('santri.show', $santri->nis);
    }

    // Menampilkan detail santri
    public function show($nis)
    {
        $santri = Santri::where('nis', $nis)->firstOrFail();

        return view('pages.hasil_pencarian_santri', [
            'santri' => $santri,
        ]);
    }

   public function cekSaldo($nis)
{
    $santri = Santri::where('nis', $nis)->firstOrFail();

    // Koneksi ke database wali
    $waliDB = DB::connection('wali');

    // Hitung total masuk
    $totalMasuk = $waliDB->table('transaksi')
        ->where('santri_id', $santri->id)
        ->where('tipe', 'masuk')
        ->sum('jumlah');

    // Hitung total keluar
    $totalKeluar = $waliDB->table('transaksi')
        ->where('santri_id', $santri->id)
        ->where('tipe', 'keluar')
        ->sum('jumlah');

    $saldo = $totalMasuk - $totalKeluar;

    return view('pages.cek_saldo', [
        'santri' => $santri,
        'saldo' => $saldo,
    ]);
}


}
