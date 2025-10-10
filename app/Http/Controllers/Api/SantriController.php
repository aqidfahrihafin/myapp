<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SantriController extends Controller
{

    public function index()
    {
        return Santri::with(['rayon', 'kamar', 'lembaga', 'periode', 'tagihan', 'persentaseTagihan' ])->get();
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string',
            'rayon_id' => 'required|exists:rayon,id',
            'kamar_id' => 'required|exists:kamar,id',
            'lembaga_id' => 'required|exists:lembaga,id',
            'periode_id' => 'required|exists:periode,id',
        ]);

        $santri = Santri::create($data);
        return response()->json($santri->load(['rayon', 'kamar', 'lembaga', 'periode']), 201);
    }

    public function show(Santri $santri)
    {
        return $santri->load(['rayon', 'kamar', 'lembaga', 'periode', 'tagihan']);
    }
    public function checkPassword(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:santri,id',
            'old_password' => 'required|string',
            'password' => 'required|string',
        ]);

        $santri = Santri::find($request->id);
        $wali=Santri::where('no_kk','=',$santri->no_kk)->get();
        // Gunakan Hash::check untuk membandingkan password
        if ($santri && Hash::check($request->old_password, $santri->password)) {
            foreach($wali as $w){
                $w->password=Hash::make($request->password);
                $w->save();
            }
        }else{
             return response()->json(['message' => 'Password tidak cocok'.$request->old_password.'\n'.$santri->password], 403);
        }
        return response()->json(['message' => 'Password cocok'], 200);
        
    }
    public function update(Request $request, Santri $santri)
    {
        $data = $request->validate([
            'nama_wali'          => 'required|string',
            'email_wali'         => 'required|string|email',
            'no_hp_wali'         => 'required|string',
            'alamat_wali'        => 'required|string',
            'tanggal_lahir_wali' => 'required|date',
            'no_kk'              => 'required|string',
            'password'           => 'nullable|string|min:6', // tambahkan ini
        ]);

        $santri->update($data);

        return response()->json([
            'message' => 'Data santri berhasil diperbarui',
            'data'    => $santri->load(['rayon', 'kamar', 'lembaga', 'periode']),
        ]);
    }

    public function destroy(Santri $santri)
    {
        $santri->delete();
        return response()->json(['message' => 'Deleted']);
    }

}
