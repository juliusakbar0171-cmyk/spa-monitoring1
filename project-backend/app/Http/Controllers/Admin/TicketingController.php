<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Ticketing;

class TicketingController extends Controller
{
    public function index()
    {
            $ticketing = Ticketing::with('umkm','bantuan', 'surveyor', 'admin')->latest()->get();
            return response()->json([
                'success' => true,
                'message' => 'Daftar ticketing berhasil diambil.',
                'data' => $ticketing,
            ]);
    }

    public function assignSurveyor(Request $request, $id)
    {
        $ticketing = Ticketing::findOrFail($id);

        $request->validate([
            'surveyor_id' => 'required|exists:users,id',
        ]);

        $ticketing->update([
            'surveyor_id' => $request->surveyor_id,
            'status' => 'assigned',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Surveyor berhasil ditugaskan.',
            'data' => $ticketing
        ]);
    }

    public function cairkan(Request $request, $id)
    {
        $ticketing = Ticketing::findOrFail($id);

        $request->validate([
            'tgl_pencairan' => 'required|date',
            'omset_aktual' => 'required|numeric',
        ]);

        $ticketing->update([
            'tgl_pencairan' => $request->tgl_pencairan,
            'omset_aktual' => $request->omset_aktual,
            'status' => 'cair',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pencairan berhasil dilakukan.',
            'data' => $ticketing
        ]);
    }


    public function destroy($id)
    {
        $ticketing = Ticketing::findOrFail($id);
        $ticketing->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ticketing berhasil dihapus.',
        ]);
    }
}

