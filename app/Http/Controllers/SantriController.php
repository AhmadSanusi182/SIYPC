<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use Illuminate\Http\Request;

class SantriController extends Controller
{
    /**
     * Display a listing of santri.
     */
    public function index()
    {
        $santri = Santri::with('user', 'orangTua')->paginate(15);
        return response()->json([
            'message' => 'Santri retrieved successfully',
            'data' => $santri,
        ]);
    }

    /**
     * Store a newly created santri.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:santri,user_id',
            'noru' => 'required|unique:santri,noru',
            'orang_tua_id' => 'required|exists:orang_tua,id',
            'no_hp' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|string',
            'status' => 'nullable|in:aktif,tidak_aktif',
        ]);

        $santri = Santri::create($validated);

        return response()->json([
            'message' => 'Santri created successfully',
            'data' => $santri->load('user', 'orangTua'),
        ], 201);
    }

    /**
     * Display the specified santri.
     */
    public function show(Santri $santri)
    {
        return response()->json([
            'message' => 'Santri retrieved successfully',
            'data' => $santri->load('user', 'orangTua', 'kesehatan'),
        ]);
    }

    /**
     * Update the specified santri.
     */
    public function update(Request $request, Santri $santri)
    {
        $validated = $request->validate([
            'noru' => 'unique:santri,noru,' . $santri->id,
            'orang_tua_id' => 'exists:orang_tua,id',
            'no_hp' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|string',
            'status' => 'nullable|in:aktif,tidak_aktif',
        ]);

        $santri->update($validated);

        return response()->json([
            'message' => 'Santri updated successfully',
            'data' => $santri->load('user', 'orangTua'),
        ]);
    }

    /**
     * Remove the specified santri (soft delete).
     */
    public function destroy(Santri $santri)
    {
        $santri->delete();

        return response()->json([
            'message' => 'Santri deleted successfully',
        ]);
    }

    /**
     * Get all santri by parent.
     */
    public function byOrangTua($orangTuaId)
    {
        $santri = Santri::where('orang_tua_id', $orangTuaId)
            ->with('user', 'orangTua', 'kesehatan')
            ->get();

        return response()->json([
            'message' => 'Children retrieved',
            'data' => $santri,
        ]);
    }
}
