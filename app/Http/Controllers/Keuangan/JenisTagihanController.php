<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Requests\Keuangan\StoreJenisTagihanRequest;
use App\Http\Requests\Keuangan\UpdateJenisTagihanRequest;
use App\Models\Keuangan\JenisTagihan;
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

    public function store(StoreJenisTagihanRequest $request)
    {
        $jenisTagihan = JenisTagihan::create($request->validated());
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

    public function update(UpdateJenisTagihanRequest $request, JenisTagihan $jenisTagihan)
    {
        $jenisTagihan->update($request->validated());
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
