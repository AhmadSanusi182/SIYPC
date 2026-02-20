<?php

namespace App\Http\Controllers\Keuangan;

use App\Models\Keuangan\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TagihanController extends Controller
{
    public function index()
    {
        $tagihan = Tagihan::with('jenisTagihan', 'subjek', 'pembayaran')->paginate(15);
        return response()->json([
            'message' => 'Tagihan retrieved successfully',
            'data' => $tagihan,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_tagihan_id' => 'required|exists:jenis_tagihan,id',
            'subjek_id' => 'required|exists:subjek_keuangan,id',
            'periode' => 'required|date',
            'nominal' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
            'status' => 'required|in:belum_bayar,lunas,dibatalkan',
        ]);

        // Calculate total
        $validated['total'] = $validated['nominal'] - ($validated['diskon'] ?? 0);

        $tagihan = Tagihan::create($validated);

        return response()->json([
            'message' => 'Tagihan created successfully',
            'data' => $tagihan->load('jenisTagihan', 'subjek'),
        ], 201);
    }

    public function show(Tagihan $tagihan)
    {
        return response()->json([
            'message' => 'Tagihan retrieved',
            'data' => $tagihan->load('jenisTagihan', 'subjek', 'pembayaran'),
        ]);
    }

    public function update(Request $request, Tagihan $tagihan)
    {
        $validated = $request->validate([
            'nominal' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
            'status' => 'required|in:belum_bayar,lunas,dibatalkan',
        ]);

        // Recalculate total
        $validated['total'] = $validated['nominal'] - ($validated['diskon'] ?? 0);

        $tagihan->update($validated);

        return response()->json([
            'message' => 'Tagihan updated successfully',
            'data' => $tagihan,
        ]);
    }

    public function destroy(Tagihan $tagihan)
    {
        $tagihan->delete();
        return response()->json(['message' => 'Tagihan deleted successfully']);
    }

    public function bySubjek($subjekId)
    {
        $tagihan = Tagihan::where('subjek_id', $subjekId)->with('jenisTagihan', 'pembayaran')->get();
        return response()->json([
            'message' => 'Tagihan for subject retrieved',
            'data' => $tagihan,
        ]);
    }
}
