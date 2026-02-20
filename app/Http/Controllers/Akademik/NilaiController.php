<?php

namespace App\Http\Controllers\Akademik;

use App\Models\Akademik\Nilai;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class NilaiController extends Controller
{
    public function index()
    {
        $nilai = Nilai::with('siswa', 'mapel', 'jenisNilai', 'tahunAjaran', 'rombel')->paginate(15);
        return response()->json([
            'message' => 'Nilai retrieved successfully',
            'data' => $nilai,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'mapel_id' => 'required|exists:mapel,id',
            'jenis_nilai_id' => 'required|exists:jenis_nilai,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'rombel_id' => 'required|exists:rombel,id',
            'nilai' => 'required|numeric|between:0,100',
            'semester' => 'required|in:1,2',
        ]);

        $nilai = Nilai::create($validated);

        return response()->json([
            'message' => 'Nilai created successfully',
            'data' => $nilai->load('siswa', 'mapel', 'jenisNilai'),
        ], 201);
    }

    public function show(Nilai $nilai)
    {
        return response()->json([
            'message' => 'Nilai retrieved',
            'data' => $nilai->load('siswa', 'mapel', 'jenisNilai', 'tahunAjaran', 'rombel'),
        ]);
    }

    public function update(Request $request, Nilai $nilai)
    {
        $validated = $request->validate([
            'nilai' => 'required|numeric|between:0,100',
            'semester' => 'required|in:1,2',
        ]);

        $nilai->update($validated);

        return response()->json([
            'message' => 'Nilai updated successfully',
            'data' => $nilai->load('siswa', 'mapel', 'jenisNilai'),
        ]);
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return response()->json(['message' => 'Nilai deleted successfully']);
    }

    public function bySiswa($siswaId)
    {
        $nilai = Nilai::where('siswa_id', $siswaId)->with('mapel', 'jenisNilai')->get();
        return response()->json([
            'message' => 'Nilai for student retrieved',
            'data' => $nilai,
        ]);
    }
}
