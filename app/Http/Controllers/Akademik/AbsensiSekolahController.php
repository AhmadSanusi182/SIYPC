<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Requests\Akademik\StoreAbsensiSekolahRequest;
use App\Http\Requests\Akademik\UpdateAbsensiSekolahRequest;
use App\Models\Akademik\AbsensiSekolah;
use Illuminate\Routing\Controller;

class AbsensiSekolahController extends Controller
{
    public function index()
    {
        $absensi = AbsensiSekolah::with('siswa', 'jadwalMengajar')->paginate(15);
        return response()->json([
            'message' => 'Absensi retrieved successfully',
            'data' => $absensi,
        ]);
    }

    public function store(StoreAbsensiSekolahRequest $request)
    {
        $absensi = AbsensiSekolah::create($request->validated());
        return response()->json([
            'message' => 'Absensi created successfully',
            'data' => $absensi->load('siswa', 'jadwalMengajar'),
        ], 201);
    }

    public function show(AbsensiSekolah $absensi)
    {
        return response()->json([
            'message' => 'Absensi retrieved',
            'data' => $absensi->load('siswa', 'jadwalMengajar'),
        ]);
    }

    public function update(UpdateAbsensiSekolahRequest $request, AbsensiSekolah $absensi)
    {
        $absensi->update($request->validated());
        return response()->json([
            'message' => 'Absensi updated successfully',
            'data' => $absensi,
        ]);
    }

    public function destroy(AbsensiSekolah $absensi)
    {
        $absensi->delete();
        return response()->json(['message' => 'Absensi deleted successfully']);
    }

    public function bySiswa($siswaId)
    {
        $absensi = AbsensiSekolah::where('siswa_id', $siswaId)->with('jadwalMengajar')->get();
        return response()->json([
            'message' => 'Absensi for student retrieved',
            'data' => $absensi,
        ]);
    }
}
