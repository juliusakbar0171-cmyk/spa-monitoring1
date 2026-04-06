<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Ticketing;

class TicketingController extends Controller
{
    public function index()
    {
            $ticketing = Ticketing::latest()->get();
            return response()->json([
                'success' => true,
                'message' => 'Daftar ticketing berhasil diambil.',
                'data' => $ticketing,
            ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'umkm_id' => 'required|uuid|exists:umkms,id',
            'bantuan_id' => 'nullable|uuid|exists:bantuans,id',
            'surveyor_id' => 'required|uuid|exists:users,id',
            'admin_id' => 'required|uuid|exists:users,id',
            'nominal_diajukan' => 'required|numeric',
            'tenor_bulan' => 'required|integer',
            'cicilan_perbulan' => 'required|numeric',
            'status' => 'required|string|in:pending,approved,rejected',
        ]);

        $ticketing = Ticketing::create([
            'umkm_id' => $request->umkm_id,
            'bantuan_id' => $request->bantuan_id,
            'surveyor_id' => $request->surveyor_id,
            'admin_id' => $request->admin_id,
            'nominal_diajukan' => $request->nominal_diajukan,
            'tenor_bulan' => $request->tenor_bulan,
            'cicilan_perbulan' => $request->cicilan_perbulan,
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ticketing berhasil dibuat.',
            'data' => $ticketing,
        ], 201);
    }

    public function show(string $id)
    {
        $ticketing = Ticketing::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $ticketing,
        ]);
    }
}
