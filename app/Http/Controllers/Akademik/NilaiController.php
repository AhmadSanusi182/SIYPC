<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Requests\Akademik\StoreNilaiRequest;
use App\Http\Requests\Akademik\UpdateNilaiRequest;
use App\Models\Akademik\Nilai;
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

    public function store(StoreNilaiRequest $request)
    {
        $nilai = Nilai::create($request->validated());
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

    public function update(UpdateNilaiRequest $request, Nilai $nilai)
    {
        $nilai->update($request->validated());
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
