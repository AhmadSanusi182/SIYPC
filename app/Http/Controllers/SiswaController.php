<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Display a listing of students.
     */
    public function index()
    {
        $siswa = Siswa::with('user', 'kelas', 'orangTua', 'rombel')->paginate(15);
        return response()->json([
            'message' => 'Students retrieved successfully',
            'data' => $siswa,
        ]);
    }

    /**
     * Store a newly created student.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:siswa,user_id',
            'nis' => 'required|unique:siswa,nis',
            'nisn' => 'nullable|unique:siswa,nisn',
            'kelas_id' => 'required|exists:kelas,id',
            'orang_tua_id' => 'required|exists:orang_tua,id',
            'no_hp' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|string',
            'status' => 'nullable|in:aktif,tidak_aktif',
        ]);

        $siswa = Siswa::create($validated);

        return response()->json([
            'message' => 'Student created successfully',
            'data' => $siswa->load('user', 'kelas', 'orangTua', 'rombel'),
        ], 201);
    }

    /**
     * Display the specified student.
     */
    public function show(Siswa $siswa)
    {
        return response()->json([
            'message' => 'Student retrieved successfully',
            'data' => $siswa->load('user', 'kelas', 'orangTua', 'rombel', 'nilai', 'absensi'),
        ]);
    }

    /**
     * Update the specified student.
     */
    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nis' => 'unique:siswa,nis,' . $siswa->id,
            'nisn' => 'nullable|unique:siswa,nisn,' . $siswa->id,
            'kelas_id' => 'exists:kelas,id',
            'orang_tua_id' => 'exists:orang_tua,id',
            'no_hp' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|string',
            'status' => 'nullable|in:aktif,tidak_aktif',
        ]);

        $siswa->update($validated);

        return response()->json([
            'message' => 'Student updated successfully',
            'data' => $siswa->load('user', 'kelas', 'orangTua', 'rombel'),
        ]);
    }

    /**
     * Remove the specified student (soft delete).
     */
    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return response()->json([
            'message' => 'Student deleted successfully',
        ]);
    }

    /**
     * Get all students in a specific class.
     */
    public function byKelas($kelasId)
    {
        $siswa = Siswa::where('kelas_id', $kelasId)
            ->with('user', 'kelas', 'orangTua')
            ->get();

        return response()->json([
            'message' => 'Students in class retrieved',
            'data' => $siswa,
        ]);
    }

    /**
     * Get all students by parent.
     */
    public function byOrangTua($orangTuaId)
    {
        $siswa = Siswa::where('orang_tua_id', $orangTuaId)
            ->with('user', 'kelas', 'orangTua')
            ->get();

        return response()->json([
            'message' => 'Children retrieved',
            'data' => $siswa,
        ]);
    }
}
