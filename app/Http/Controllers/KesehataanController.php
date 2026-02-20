<?php

namespace App\Http\Controllers;

use App\Models\Kesehatan;
use Illuminate\Http\Request;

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
    public function store(Request $request)
    {
        $validated = $request->validate([
            'santri_id' => 'required|exists:santri,id',
            'tanggal_periksa' => 'required|date',
            'berat_badan' => 'nullable|numeric|min:0',
            'tinggi_badan' => 'nullable|numeric|min:0',
            'golongan_darah' => 'nullable|in:A,B,AB,O',
            'riwayat_penyakit' => 'nullable|string',
            'alergi' => 'nullable|string',
            'catatan_kesehatan' => 'nullable|string',
        ]);

        $kesehatan = Kesehatan::create($validated);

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
    public function update(Request $request, Kesehatan $kesehatan)
    {
        $validated = $request->validate([
            'tanggal_periksa' => 'date',
            'berat_badan' => 'nullable|numeric|min:0',
            'tinggi_badan' => 'nullable|numeric|min:0',
            'golongan_darah' => 'nullable|in:A,B,AB,O',
            'riwayat_penyakit' => 'nullable|string',
            'alergi' => 'nullable|string',
            'catatan_kesehatan' => 'nullable|string',
        ]);

        $kesehatan->update($validated);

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
