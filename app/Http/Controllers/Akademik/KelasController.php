<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Requests\Akademik\StoreKelasRequest;
use App\Http\Requests\Akademik\UpdateKelasRequest;
use App\Models\Akademik\Kelas;
use Illuminate\Routing\Controller;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with('jenjang', 'rombel')->paginate(15);
        return response()->json([
            'message' => 'Kelas retrieved successfully',
            'data' => $kelas,
        ]);
    }

    public function store(StoreKelasRequest $request)
    {
        $kelas = Kelas::create($request->validated());
        return response()->json([
            'message' => 'Kelas created successfully',
            'data' => $kelas->load('jenjang'),
        ], 201);
    }

    public function show(Kelas $kelas)
    {
        return response()->json([
            'message' => 'Kelas retrieved',
            'data' => $kelas->load('jenjang', 'rombel'),
        ]);
    }

    public function update(UpdateKelasRequest $request, Kelas $kelas)
    {
        $kelas->update($request->validated());
        return response()->json([
            'message' => 'Kelas updated successfully',
            'data' => $kelas->load('jenjang'),
        ]);
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();
        return response()->json(['message' => 'Kelas deleted successfully']);
    }
}
