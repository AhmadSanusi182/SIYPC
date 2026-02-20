<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Requests\Akademik\StoreJenjangRequest;
use App\Http\Requests\Akademik\UpdateJenjangRequest;
use App\Models\Akademik\Jenjang;
use Illuminate\Routing\Controller;

class JenjangController extends Controller
{
    public function index()
    {
        $jenjang = Jenjang::with('kelas', 'mapel')->paginate(15);
        return response()->json([
            'message' => 'Jenjang retrieved successfully',
            'data' => $jenjang,
        ]);
    }

    public function store(StoreJenjangRequest $request)
    {
        $jenjang = Jenjang::create($request->validated());
        return response()->json([
            'message' => 'Jenjang created successfully',
            'data' => $jenjang,
        ], 201);
    }

    public function show(Jenjang $jenjang)
    {
        return response()->json([
            'message' => 'Jenjang retrieved',
            'data' => $jenjang->load('kelas', 'mapel'),
        ]);
    }

    public function update(UpdateJenjangRequest $request, Jenjang $jenjang)
    {
        $jenjang->update($request->validated());
        return response()->json([
            'message' => 'Jenjang updated successfully',
            'data' => $jenjang,
        ]);
    }

    public function destroy(Jenjang $jenjang)
    {
        $jenjang->delete();
        return response()->json(['message' => 'Jenjang deleted successfully']);
    }
}
