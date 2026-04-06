<?php


namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Bantuan;

class BantuanController extends Controller
{
    public function index()
    {
        $bantuan = Bantuan::latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar bantuan berhasil diambil.',
            'data' => $bantuan
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bantuan' => 'required|string|max:255',
            'max_bantuan' => 'required|numeric',
            'min_bantuan' => 'required|numeric',
            'bunga_persen' => 'required|numeric',
            'max_tenor' => 'required|integer',
        ]);

        $bantuan = Bantuan::create([
            'nama_bantuan' => $request->nama_bantuan,
            'max_bantuan' => $request->max_bantuan,
            'min_bantuan' => $request->min_bantuan,
            'bunga_persen' => $request->bunga_persen,
            'max_tenor' => $request->max_tenor,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bantuan berhasil dibuat.',
            'data' => $bantuan
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $bantuan = Bantuan::findOrFail($id);

        $request->validate([
            'nama_bantuan' => 'required|string|max:255',
            'max_bantuan' => 'required|numeric',
            'min_bantuan' => 'required|numeric',
            'bunga_persen' => 'required|numeric',
            'max_tenor' => 'required|integer',
        ]);

        $bantuan->update([
            'nama_bantuan' => $request->nama_bantuan,
            'max_bantuan' => $request->max_bantuan,
            'min_bantuan' => $request->min_bantuan,
            'bunga_persen' => $request->bunga_persen,
            'max_tenor' => $request->max_tenor,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bantuan berhasil diperbarui.',
            'data' => $bantuan
        ]);
    }

    public function destroy($id)
    {
        $bantuan = Bantuan::findOrFail($id);
        $bantuan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Bantuan berhasil dihapus.'
        ]);
    }
}
