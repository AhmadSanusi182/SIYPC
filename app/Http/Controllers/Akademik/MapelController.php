<?php

namespace App\Http\Controllers\Akademik;

use App\Models\Akademik\Mapel;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class MapelController extends Controller
{
    public function index()
    {
        $mapel = Mapel::with('jenjang', 'guru')->paginate(15);
        return response()->json([
            'message' => 'Mapel retrieved successfully',
            'data' => $mapel,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'kode' => 'required|string|unique:mapel,kode',
            'kkm' => 'required|integer|between:0,100',
            'jenjang_id' => 'required|exists:jenjang,id',
        ]);

        $mapel = Mapel::create($validated);

        return response()->json([
            'message' => 'Mapel created successfully',
            'data' => $mapel->load('jenjang'),
        ], 201);
    }

    public function show(Mapel $mapel)
    {
        return response()->json([
            'message' => 'Mapel retrieved',
            'data' => $mapel->load('jenjang', 'guru', 'nilai'),
        ]);
    }

    public function update(Request $request, Mapel $mapel)
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'kode' => 'required|string|unique:mapel,kode,' . $mapel->id,
            'kkm' => 'required|integer|between:0,100',
            'jenjang_id' => 'required|exists:jenjang,id',
        ]);

        $mapel->update($validated);

        return response()->json([
            'message' => 'Mapel updated successfully',
            'data' => $mapel->load('jenjang'),
        ]);
    }

    public function destroy(Mapel $mapel)
    {
        $mapel->delete();
        return response()->json(['message' => 'Mapel deleted successfully']);
    }
}
