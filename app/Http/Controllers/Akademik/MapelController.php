<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Requests\Akademik\StoreMapelRequest;
use App\Http\Requests\Akademik\UpdateMapelRequest;
use App\Models\Akademik\Mapel;
use Illuminate\Routing\Controller;

class MapelController extends Controller
{
    public function index()
    {
        $mapel = Mapel::with('jenjang', 'guru')->paginate(15);
        return response()->json([
            'message' => 'Mapel retrieved successfully',
            'data' => $mapel,
        ]);
    }

    public function store(StoreMapelRequest $request)
    {
        $mapel = Mapel::create($request->validated());
        return response()->json([
            'message' => 'Mapel created successfully',
            'data' => $mapel->load('jenjang'),
        ], 201);
    }

    public function show(Mapel $mapel)
    {
        return response()->json([
            'message' => 'Mapel retrieved',
            'data' => $mapel->load('jenjang', 'guru', 'nilai'),
        ]);
    }

    public function update(UpdateMapelRequest $request, Mapel $mapel)
    {
        $mapel->update($request->validated());
        return response()->json([
            'message' => 'Mapel updated successfully',
            'data' => $mapel->load('jenjang'),
        ]);
    }

    public function destroy(Mapel $mapel)
    {
        $mapel->delete();
        return response()->json(['message' => 'Mapel deleted successfully']);
    }
}
