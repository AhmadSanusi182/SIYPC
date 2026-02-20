<?php

namespace App\Http\Controllers\Akademik;

use App\Models\Akademik\Kelas;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with('jenjang', 'rombel')->paginate(15);
        return response()->json([
            'message' => 'Kelas retrieved successfully',
            'data' => $kelas,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'kode' => 'required|string|unique:kelas,kode',
            'jenjang_id' => 'required|exists:jenjang,id',
        ]);

        $kelas = Kelas::create($validated);

        return response()->json([
            'message' => 'Kelas created successfully',
            'data' => $kelas->load('jenjang'),
        ], 201);
    }

    public function show(Kelas $kelas)
    {
        return response()->json([
            'message' => 'Kelas retrieved',
            'data' => $kelas->load('jenjang', 'rombel'),
        ]);
    }

    public function update(Request $request, Kelas $kelas)
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'kode' => 'required|string|unique:kelas,kode,' . $kelas->id,
            'jenjang_id' => 'required|exists:jenjang,id',
        ]);

        $kelas->update($validated);

        return response()->json([
            'message' => 'Kelas updated successfully',
            'data' => $kelas->load('jenjang'),
        ]);
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();
        return response()->json(['message' => 'Kelas deleted successfully']);
    }
}
