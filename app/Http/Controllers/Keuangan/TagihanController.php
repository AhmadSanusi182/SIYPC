<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Requests\Keuangan\StoreTagihanRequest;
use App\Http\Requests\Keuangan\UpdateTagihanRequest;
use App\Models\Keuangan\Tagihan;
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

    public function store(StoreTagihanRequest $request)
    {
        $validated = $request->validated();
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

    public function update(UpdateTagihanRequest $request, Tagihan $tagihan)
    {
        $validated = $request->validated();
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
