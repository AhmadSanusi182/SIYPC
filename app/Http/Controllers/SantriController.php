<?php

namespace App\Http\Controllers;

use App\Http\Requests\SantriUpdateRequest;
use App\Http\Requests\StoreSantriRequest;
use App\Models\Santri;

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
    public function store(StoreSantriRequest $request)
    {
        $santri = Santri::create($request->validated());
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
    public function update(SantriUpdateRequest $request, Santri $santri)
    {
        $validated = $request->validated();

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
