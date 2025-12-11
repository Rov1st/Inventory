<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisBarang;

class JenisBarangController extends Controller
{
    // Create
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|min:2|unique:jenis_barang,nama'
        ]);

        $jenis = JenisBarang::create(['nama' => $request->nama]);

        // Return JSON for AJAX requests
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'jenis' => $jenis,
                'message' => 'Jenis barang berhasil ditambahkan'
            ]);
        }

        return back()->with('jenis_created', 'Jenis barang berhasil ditambahkan');
    }

    // Update
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|min:2|unique:jenis_barang,nama,' . $id
        ]);

        $jenis = JenisBarang::findOrFail($id);
        $oldNama = $jenis->nama;
        $jenis->update(['nama' => $request->nama]);

        // Return JSON for AJAX requests
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'jenis' => $jenis,
                'oldNama' => $oldNama,
                'message' => 'Jenis barang berhasil diupdate'
            ]);
        }

        return back()->with('jenis_updated', 'Jenis barang berhasil diupdate');
    }

    // Delete
    public function destroy(Request $request, $id)
    {
        $jenis = JenisBarang::findOrFail($id);
        $deletedNama = $jenis->nama;
        $jenis->delete();

        // Return JSON for AJAX requests
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'deletedNama' => $deletedNama,
                'message' => 'Jenis barang berhasil dihapus'
            ]);
        }

        return back()->with('jenis_deleted', 'Jenis barang berhasil dihapus');
    }
}
