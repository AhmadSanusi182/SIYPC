<?php

namespace App\Http\Controllers\Keuangan;

use App\Models\Keuangan\TarifTagihan;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TarifTagihanController extends Controller
{
    public function index()
    {
        $tarif = TarifTagihan::with('jenisTagihan', 'jenjang', 'kelas')->paginate(15);
        return response()->json([
            'message' => 'Tarif Tagihan retrieved successfully',
            'data' => $tarif,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_tagihan_id' => 'required|exists:jenis_tagihan,id',
            'jenjang_id' => 'required|exists:jenjang,id',
            'kelas_id' => 'required|exists:kelas,id',
            'nominal' => 'required|numeric|min:0',
            'berlaku_mulai' => 'required|date',
            'berlaku_sampai' => 'required|date|after:berlaku_mulai',
        ]);

        $tarif = TarifTagihan::create($validated);

        return response()->json([
            'message' => 'Tarif Tagihan created successfully',
            'data' => $tarif->load('jenisTagihan', 'jenjang', 'kelas'),
        ], 201);
    }

    public function show(TarifTagihan $tarif)
    {
        return response()->json([
            'message' => 'Tarif Tagihan retrieved',
            'data' => $tarif->load('jenisTagihan', 'jenjang', 'kelas'),
        ]);
    }

    public function update(Request $request, TarifTagihan $tarif)
    {
        $validated = $request->validate([
            'nominal' => 'required|numeric|min:0',
            'berlaku_mulai' => 'required|date',
            'berlaku_sampai' => 'required|date|after:berlaku_mulai',
        ]);

        $tarif->update($validated);

        return response()->json([
            'message' => 'Tarif Tagihan updated successfully',
            'data' => $tarif->load('jenisTagihan', 'jenjang', 'kelas'),
        ]);
    }

    public function destroy(TarifTagihan $tarif)
    {
        $tarif->delete();
        return response()->json(['message' => 'Tarif Tagihan deleted successfully']);
    }
}
