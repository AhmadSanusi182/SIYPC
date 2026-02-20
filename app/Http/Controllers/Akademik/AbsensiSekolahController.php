<?php

namespace App\Http\Controllers\Akademik;

use App\Models\Akademik\AbsensiSekolah;
use Illuminate\Http\Request;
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'jadwal_mengajar_id' => 'required|exists:jadwal_mengajar,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,izin,sakit,alpha',
            'keterangan' => 'nullable|string',
        ]);

        $absensi = AbsensiSekolah::create($validated);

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

    public function update(Request $request, AbsensiSekolah $absensi)
    {
        $validated = $request->validate([
            'status' => 'required|in:hadir,izin,sakit,alpha',
            'keterangan' => 'nullable|string',
        ]);

        $absensi->update($validated);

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
