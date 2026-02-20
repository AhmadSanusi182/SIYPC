<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKesehatanRequest;
use App\Models\Kesehatan;

class KesehataanController extends Controller
{
    /**
     * Display a listing of health records.
     */
    public function index()
    {
        $kesehatan = Kesehatan::with('santri')->paginate(15);
        return response()->json([
            'message' => 'Health records retrieved successfully',
            'data' => $kesehatan,
        ]);
    }

    /**
     * Store a newly created health record.
     */
    public function store(StoreKesehatanRequest $request)
    {
        $kesehatan = Kesehatan::create($request->validated());
        return response()->json([
            'message' => 'Health record created successfully',
            'data' => $kesehatan->load('santri'),
        ], 201);
    }

    /**
     * Display the specified health record.
     */
    public function show(Kesehatan $kesehatan)
    {
        return response()->json([
            'message' => 'Health record retrieved successfully',
            'data' => $kesehatan->load('santri'),
        ]);
    }

    /**
     * Update the specified health record.
     */
    public function update(\App\Http\Requests\UpdateKesehatanRequest $request, Kesehatan $kesehatan)
    {
        $kesehatan->update($request->validated());
        return response()->json([
            'message' => 'Health record updated successfully',
            'data' => $kesehatan->load('santri'),
        ]);
    }

    /**
     * Remove the specified health record (soft delete).
     */
    public function destroy(Kesehatan $kesehatan)
    {
        $kesehatan->delete();

        return response()->json([
            'message' => 'Health record deleted successfully',
        ]);
    }

    /**
     * Get all health records for a specific santri.
     */
    public function bySantri($santriId)
    {
        $kesehatan = Kesehatan::where('santri_id', $santriId)
            ->with('santri')
            ->orderBy('tanggal_periksa', 'desc')
            ->get();

        return response()->json([
            'message' => 'Health records for santri',
            'data' => $kesehatan,
        ]);
    }
}
