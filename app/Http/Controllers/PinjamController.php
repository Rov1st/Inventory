<?php

namespace App\Http\Controllers;

use App\Models\Pinjam;
use App\Models\Detail;
use App\Models\Barang;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PinjamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Pinjam::with(['karyawan', 'detailPeminjaman.barang'])->get();

        return view('status_pinjam.index', compact('items'));
    }

    public function kembalikan($id)
    {
        $pinjam = Pinjam::findOrFail($id);

        $pinjam->update([
            'status' => 'Dikembalikan',
            'tgl_kembali' => now(),
        ]);

        return back()->with('success', 'Barang berhasil dikembalikan.');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barang = Barang::all();
        $karyawan = Karyawan::all();
        return view('form.index', compact('barang', 'karyawan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'id_peminjam' => 'required|integer',
            'tgl_pinjam' => 'required|date',
            'keterangan' => 'nullable|string',
            'barang' => 'required|array|min:1',
            'barang.*.id_barang' => 'required|integer|exists:barang,id',
            'barang.*.qty' => 'required|integer|min:1',
            'barang.*.kategori' => 'required|in:Pinjam,Minta',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Cek duplikasi barang
        $barangIds = array_column($request->barang, 'id_barang');
        $uniqueBarangIds = array_unique($barangIds);

        if (count($barangIds) !== count($uniqueBarangIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Barang yang sama tidak boleh dipilih lebih dari satu kali. Silakan tambah jumlah pada barang yang sudah ada.',
            ], 422);
        }

        // Cek stok barang
        $stokTidakCukup = [];
        foreach ($request->barang as $item) {
            $barang = Barang::find($item['id_barang']);
            if ($barang && $barang->stok < $item['qty']) {
                $stokTidakCukup[] = [
                    'nama_barang' => $barang->nama_barang,
                    'stok_tersedia' => $barang->stok,
                    'qty_diminta' => $item['qty']
                ];
            }
        }

        if (!empty($stokTidakCukup)) {
            return response()->json([
                'success' => false,
                'message' => 'Stok ' . $barang->nama_barang . ' tidak mencukupi',
                'data' => $stokTidakCukup
            ], 422);
        }

        // Gunakan database transaction untuk keamanan data
        DB::beginTransaction();

        try {
            // Simpan data peminjaman utama
            $pinjam = Pinjam::create([
                'id_peminjam' => $request->id_peminjam,
                'tgl_pinjam' => $request->tgl_pinjam,
                'tgl_kembali' => null,
                'status' => 'Dipinjam',
                'keterangan' => $request->keterangan
            ]);

            // Simpan detail peminjaman dan kurangi stok
            foreach ($request->barang as $item) {
                Detail::create([
                    'id_pinjam' => $pinjam->id,
                    'id_barang' => $item['id_barang'],
                    'qty' => $item['qty'],
                    'kategori' => $item['kategori']
                ]);

                // Kurangi stok hanya jika kategori "Pinjam"
                $barang = Barang::find($item['id_barang']);
                $barang->stok -= $item['qty'];
                $barang->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Peminjaman berhasil disimpan',
                'data' => [
                    'id_pinjam' => $pinjam->id,
                    'id_peminjam' => $pinjam->id_peminjam,
                    'tgl_pinjam' => $pinjam->tgl_pinjam,
                    'status' => $pinjam->status,
                    'total_barang' => count($request->barang)
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan peminjaman',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pinjam $pinjam)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pinjam $pinjam)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pinjam $pinjam)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pinjam $pinjam)
    {
        //
    }
}
