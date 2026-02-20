<?php

namespace App\Http\Controllers;

use App\Models\OrangTua;
use Illuminate\Http\Request;

class OrangTuaController extends Controller
{
    /**
     * Display a listing of parents.
     */
    public function index()
    {
        $orangTua = OrangTua::with('user', 'alamat')->paginate(15);
        return response()->json([
            'message' => 'Parents retrieved successfully',
            'data' => $orangTua,
        ]);
    }

    /**
     * Store a newly created parent.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:orang_tua,user_id',
            'nik' => 'required|unique:orang_tua,nik',
            'hubungan' => 'nullable|string',
            'pekerjaan' => 'nullable|string',
            'no_hp' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|string',
            'pendidikan' => 'nullable|string',
            'status' => 'nullable|in:aktif,tidak_aktif',
        ]);

        $orangTua = OrangTua::create($validated);

        return response()->json([
            'message' => 'Parent created successfully',
            'data' => $orangTua->load('user', 'alamat'),
        ], 201);
    }

    /**
     * Display the specified parent.
     */
    public function show(OrangTua $orangTua)
    {
        return response()->json([
            'message' => 'Parent retrieved successfully',
            'data' => $orangTua->load('user', 'alamat', 'siswa', 'santri'),
        ]);
    }

    /**
     * Update the specified parent.
     */
    public function update(Request $request, OrangTua $orangTua)
    {
        $validated = $request->validate([
            'nik' => 'unique:orang_tua,nik,' . $orangTua->id,
            'hubungan' => 'nullable|string',
            'pekerjaan' => 'nullable|string',
            'no_hp' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|string',
            'pendidikan' => 'nullable|string',
            'status' => 'nullable|in:aktif,tidak_aktif',
        ]);

        $orangTua->update($validated);

        return response()->json([
            'message' => 'Parent updated successfully',
            'data' => $orangTua->load('user', 'alamat'),
        ]);
    }

    /**
     * Remove the specified parent (soft delete).
     */
    public function destroy(OrangTua $orangTua)
    {
        $orangTua->delete();

        return response()->json([
            'message' => 'Parent deleted successfully',
        ]);
    }

    /**
     * Get children (siswa & santri) of a parent.
     */
    public function anak(OrangTua $orangTua)
    {
        return response()->json([
            'message' => 'Children retrieved',
            'data' => [
                'siswa' => $orangTua->siswa()->with('user', 'kelas')->get(),
                'santri' => $orangTua->santri()->with('user')->get(),
            ],
        ]);
    }
}
