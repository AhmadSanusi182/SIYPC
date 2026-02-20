<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrangTuaRequest;
use App\Http\Requests\UpdateOrangTuaRequest;
use App\Models\OrangTua;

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
    public function store(StoreOrangTuaRequest $request)
    {
        $orangTua = OrangTua::create($request->validated());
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
    public function update(UpdateOrangTuaRequest $request, OrangTua $orangTua)
    {
        $orangTua->update($request->validated());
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
