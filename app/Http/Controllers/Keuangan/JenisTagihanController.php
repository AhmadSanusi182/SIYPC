<?php

namespace App\Http\Controllers\Keuangan;

use App\Models\Keuangan\JenisTagihan;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class JenisTagihanController extends Controller
{
    public function index()
    {
        $jenisTagihan = JenisTagihan::with('tarif', 'tagihan')->paginate(15);
        return response()->json([
            'message' => 'Jenis Tagihan retrieved successfully',
            'data' => $jenisTagihan,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|unique:jenis_tagihan,nama',
            'kategori' => 'required|string',
            'is_bulanan' => 'boolean',
        ]);

        $jenisTagihan = JenisTagihan::create($validated);

        return response()->json([
            'message' => 'Jenis Tagihan created successfully',
            'data' => $jenisTagihan,
        ], 201);
    }

    public function show(JenisTagihan $jenisTagihan)
    {
        return response()->json([
            'message' => 'Jenis Tagihan retrieved',
            'data' => $jenisTagihan->load('tarif', 'tagihan'),
        ]);
    }

    public function update(Request $request, JenisTagihan $jenisTagihan)
    {
        $validated = $request->validate([
            'nama' => 'required|string|unique:jenis_tagihan,nama,' . $jenisTagihan->id,
            'kategori' => 'required|string',
            'is_bulanan' => 'boolean',
        ]);

        $jenisTagihan->update($validated);

        return response()->json([
            'message' => 'Jenis Tagihan updated successfully',
            'data' => $jenisTagihan,
        ]);
    }

    public function destroy(JenisTagihan $jenisTagihan)
    {
        $jenisTagihan->delete();
        return response()->json(['message' => 'Jenis Tagihan deleted successfully']);
    }
}
