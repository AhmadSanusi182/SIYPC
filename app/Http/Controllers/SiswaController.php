<?php

namespace App\Http\Controllers;

use App\Http\Requests\SiswaUpdateRequest;
use App\Http\Requests\StoreSiswaRequest;
use App\Models\Siswa;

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
    public function store(StoreSiswaRequest $request)
    {
        $siswa = Siswa::create($request->validated());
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
    public function update(SiswaUpdateRequest $request, Siswa $siswa)
    {
        $validated = $request->validated();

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
