<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Umkm;

class UmkmController extends Controller
{
    public function index()
    {
        $umkm = Umkm::with('customer')->latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar UMKM berhasil diambil.',
            'data' => $umkm,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|uuid|exists:customers,id',
            'nama_usaha' => 'required|string|max:255',
            'alamat_usaha' => 'required|string|max:255',
            'jenis_usaha' => 'required|string|max:255',
            'omset_bulanan' => 'required|numeric',
            'foto_usaha' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $umkm = Umkm::create([
            'customer_id' => $request->customer_id,
            'nama_usaha' => $request->nama_usaha,
            'alamat_usaha' => $request->alamat_usaha,
            'jenis_usaha' => $request->jenis_usaha,
            'omset_bulanan' => $request->omset_bulanan,
            'foto_usaha' => $request->foto_usaha,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'UMKM berhasil dibuat.',
            'data' => $umkm,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $umkm = Umkm::findOrFail($id);

        $request->validate([
            'customer_id' => 'required|uuid|exists:customers,id',
            'nama_usaha' => 'required|string|max:255',
            'alamat_usaha' => 'required|string|max:255',
            'jenis_usaha' => 'required|string|max:255',
            'omset_bulanan' => 'required|numeric',
            'foto_usaha' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $umkm->update([
            'customer_id' => $request->customer_id,
            'nama_usaha' => $request->nama_usaha,
            'alamat_usaha' => $request->alamat_usaha,
            'jenis_usaha' => $request->jenis_usaha,
            'omset_bulanan' => $request->omset_bulanan,
            'foto_usaha' => $request->foto_usaha,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'UMKM berhasil diperbarui.',
            'data' => $umkm,
        ]);
    }

    public function destroy($id)
    {
        $umkm = Umkm::findOrFail($id);
        $umkm->delete();

        return response()->json([
            'success' => true,
            'message' => 'UMKM berhasil dihapus.',
        ]);
    }
}
