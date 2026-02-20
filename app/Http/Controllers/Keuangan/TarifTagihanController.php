<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Requests\Keuangan\StoreTarifTagihanRequest;
use App\Http\Requests\Keuangan\UpdateTarifTagihanRequest;
use App\Models\Keuangan\TarifTagihan;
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

    public function store(StoreTarifTagihanRequest $request)
    {
        $tarif = TarifTagihan::create($request->validated());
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

    public function update(UpdateTarifTagihanRequest $request, TarifTagihan $tarif)
    {
        $tarif->update($request->validated());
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
