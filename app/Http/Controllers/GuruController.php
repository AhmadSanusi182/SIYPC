<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuruUpdateRequest;
use App\Http\Requests\StoreGuruRequest;
use App\Models\Guru;

class GuruController extends Controller
{
    /**
     * Display a listing of teachers.
     */
    public function index()
    {
        $guru = Guru::with('user', 'mapel')->paginate(15);
        return response()->json([
            'message' => 'Teachers retrieved successfully',
            'data' => $guru,
        ]);
    }

    /**
     * Store a newly created teacher.
     */
    public function store(StoreGuruRequest $request)
    {
        $guru = Guru::create($request->validated());
        return response()->json([
            'message' => 'Teacher created successfully',
            'data' => $guru->load('user', 'mapel'),
        ], 201);
    }

    /**
     * Display the specified teacher.
     */
    public function show(Guru $guru)
    {
        return response()->json([
            'message' => 'Teacher retrieved successfully',
            'data' => $guru->load('user', 'mapel', 'jadwalMengajar'),
        ]);
    }

    /**
     * Update the specified teacher.
     */
    public function update(GuruUpdateRequest $request, Guru $guru)
    {
        $validated = $request->validated();

        $guru->update($validated);

        return response()->json([
            'message' => 'Teacher updated successfully',
            'data' => $guru->load('user', 'mapel'),
        ]);
    }

    /**
     * Remove the specified teacher (soft delete).
     */
    public function destroy(Guru $guru)
    {
        $guru->delete();

        return response()->json([
            'message' => 'Teacher deleted successfully',
        ]);
    }

    /**
     * Get all subjects taught by a teacher.
     */
    public function mapel(Guru $guru)
    {
        return response()->json([
            'message' => 'Subjects taught by teacher',
            'data' => $guru->mapel()->get(),
        ]);
    }

    /**
     * Get all schedule for a teacher.
     */
    public function jadwal(Guru $guru)
    {
        return response()->json([
            'message' => 'Schedule for teacher',
            'data' => $guru->jadwalMengajar()->with('mapel', 'kelas', 'rombel')->get(),
        ]);
    }
}
