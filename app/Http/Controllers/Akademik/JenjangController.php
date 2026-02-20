<?php

namespace App\Http\Controllers\Akademik;

use App\Models\Akademik\Jenjang;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class JenjangController extends Controller
{
    public function index()
    {
        $jenjang = Jenjang::with('kelas', 'mapel')->paginate(15);
        return response()->json([
            'message' => 'Jenjang retrieved successfully',
            'data' => $jenjang,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|unique:jenjang,nama',
        ]);

        $jenjang = Jenjang::create($validated);

        return response()->json([
            'message' => 'Jenjang created successfully',
            'data' => $jenjang,
        ], 201);
    }

    public function show(Jenjang $jenjang)
    {
        return response()->json([
            'message' => 'Jenjang retrieved',
            'data' => $jenjang->load('kelas', 'mapel'),
        ]);
    }

    public function update(Request $request, Jenjang $jenjang)
    {
        $validated = $request->validate([
            'nama' => 'required|string|unique:jenjang,nama,' . $jenjang->id,
        ]);

        $jenjang->update($validated);

        return response()->json([
            'message' => 'Jenjang updated successfully',
            'data' => $jenjang,
        ]);
    }

    public function destroy(Jenjang $jenjang)
    {
        $jenjang->delete();
        return response()->json(['message' => 'Jenjang deleted successfully']);
    }
}
