<?php

namespace App\Http\Controllers\Keuangan;

use App\Models\Keuangan\Pembayaran;
use App\Models\Keuangan\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with('tagihan')->paginate(15);
        return response()->json([
            'message' => 'Pembayaran retrieved successfully',
            'data' => $pembayaran,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tagihan_id' => 'required|exists:tagihan,id',
            'tanggal_bayar' => 'required|date',
            'jumlah_bayar' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|string',
        ]);

        $tagihan = Tagihan::find($validated['tagihan_id']);

        // Validate payment amount
        $totalPaid = $tagihan->pembayaran()->sum('jumlah_bayar');
        if ($totalPaid + $validated['jumlah_bayar'] > $tagihan->total) {
            return response()->json([
                'message' => 'Payment amount exceeds total invoice',
            ], 422);
        }

        $pembayaran = Pembayaran::create($validated);

        // Check if fully paid
        $newTotal = $tagihan->pembayaran()->sum('jumlah_bayar') + $validated['jumlah_bayar'];
        if ($newTotal >= $tagihan->total) {
            $tagihan->update(['status' => 'lunas']);
        }

        return response()->json([
            'message' => 'Pembayaran created successfully',
            'data' => $pembayaran->load('tagihan'),
        ], 201);
    }

    public function show(Pembayaran $pembayaran)
    {
        return response()->json([
            'message' => 'Pembayaran retrieved',
            'data' => $pembayaran->load('tagihan'),
        ]);
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $validated = $request->validate([
            'jumlah_bayar' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|string',
        ]);

        $pembayaran->update($validated);

        return response()->json([
            'message' => 'Pembayaran updated successfully',
            'data' => $pembayaran,
        ]);
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();
        return response()->json(['message' => 'Pembayaran deleted successfully']);
    }

    public function byTagihan($tagihanId)
    {
        $pembayaran = Pembayaran::where('tagihan_id', $tagihanId)->get();
        return response()->json([
            'message' => 'Pembayaran for invoice retrieved',
            'data' => $pembayaran,
        ]);
    }
}
