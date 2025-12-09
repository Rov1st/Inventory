<?php

namespace App\Http\Controllers;

use App\Models\Pinjam;
use App\Models\Detail;
use App\Models\Barang;
use App\Models\Karyawan;
use App\Models\BarangHilang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PinjamController extends Controller
{
    public function selesaiBarangHilang(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'id_pinjam' => 'required|integer|exists:pinjam,id',
            'id_barang' => 'required|integer|exists:barang,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return back()->with('error', 'Data tidak valid');
        }

        DB::beginTransaction();

        try {
            $idPinjam = $request->id_pinjam;
            $idBarang = $request->id_barang;
            $jumlahHilang = $request->jumlah;

            // 1. Cek apakah ada detail dengan kategori "Pinjam" untuk barang yang sama
            $detailPinjam = Detail::where('id_pinjam', $idPinjam)
                ->where('id_barang', $idBarang)
                ->where('kategori', 'Pinjam')
                ->first();

            if ($detailPinjam) {
                // Jika ada detail "Pinjam" → merge (tambah qty)
                DB::table('detail_pinjam')
                    ->where('id_pinjam', $idPinjam)
                    ->where('id_barang', $idBarang)
                    ->where('kategori', 'Pinjam')
                    ->update(['qty' => $detailPinjam->qty + $jumlahHilang]);

                // Hapus detail "Hilang"
                DB::table('detail_pinjam')
                    ->where('id_pinjam', $idPinjam)
                    ->where('id_barang', $idBarang)
                    ->where('kategori', 'Hilang')
                    ->delete();
            } else {
                // Jika tidak ada detail "Pinjam" → ubah kategori "Hilang" menjadi "Pinjam"
                DB::table('detail_pinjam')
                    ->where('id_pinjam', $idPinjam)
                    ->where('id_barang', $idBarang)
                    ->where('kategori', 'Hilang')
                    ->update(['kategori' => 'Pinjam']);
            }

            // 2. Tambah stok barang
            $barang = Barang::find($idBarang);
            if ($barang) {
                $barang->stok += $jumlahHilang;
                $barang->save();
            }

            // 3. Update status di tabel barang_hilang
            DB::table('barang_hilang')
                ->where('id_pinjam', $idPinjam)
                ->where('id_barang', $idBarang)
                ->update(['status' => 'Selesai']);

            DB::commit();

            return back()->with('success', 'Barang hilang berhasil dikembalikan dan stok telah diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menyelesaikan barang hilang: ' . $e->getMessage());
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Pinjam::with(['karyawan', 'detailPeminjaman.barang'])->orderBy('id', 'desc')->get();
        $hilang = BarangHilang::with(['karyawan', 'barang'])
            ->orderBy('id_pinjam', 'desc')
            ->where('status', 'Belum')
            ->get();

        return view('status_pinjam.index', compact('items', 'hilang'));
    }

    public function kembalikan($id)
    {
        $pinjam = Pinjam::with('detailPeminjaman')->findOrFail($id);

        // Gunakan transaction untuk keamanan
        DB::beginTransaction();

        try {
            // Update status peminjaman
            $pinjam->update([
                'status' => 'Dikembalikan',
                'tgl_kembali' => now(),
            ]);

            // Kembalikan stok untuk setiap barang yang kategorinya "Pinjam"
            foreach ($pinjam->detailPeminjaman as $detail) {
                // Hanya kembalikan stok jika kategori "Pinjam"
                // Jika kategori "Minta", tidak perlu dikembalikan
                if ($detail->kategori === 'Pinjam') {
                    $barang = Barang::find($detail->id_barang);
                    if ($barang) {
                        $barang->stok += $detail->qty;
                        $barang->save();
                    }
                }
            }

            DB::commit();

            return back()->with('success', 'Barang berhasil dikembalikan dan stok telah diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal mengembalikan barang: ' . $e->getMessage());
        }
    }

    public function hilang(Request $request)
    {
        Log::info('Request data:', $request->all());

        // Validasi input
        $validator = Validator::make($request->all(), [
            'id_pinjam' => 'required|integer|exists:pinjam,id',
            'id_peminjam' => 'required|integer|exists:Karyawan,id_krywn',
            'keterangan' => 'nullable|string',
            'barang' => 'required|array|min:1',
            'barang.*.id_barang' => 'required|integer|exists:barang,id',
            'barang.*.jumlah' => 'required|integer|min:1',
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
        if (count($barangIds) !== count(array_unique($barangIds))) {
            return response()->json([
                'success' => false,
                'message' => 'Barang yang sama tidak boleh dipilih lebih dari satu kali.',
            ], 422);
        }

        DB::beginTransaction();

        try {
            foreach ($request->barang as $item) {
                $idBarang = $item['id_barang'];
                $jumlahHilang = $item['jumlah'];

                // 1. Cari detail peminjaman yang asli
                $detailAsli = Detail::where('id_pinjam', $request->id_pinjam)
                    ->where('id_barang', $idBarang)
                    ->where('kategori', 'Pinjam')
                    ->first();

                if (!$detailAsli) {
                    throw new \Exception("Detail peminjaman tidak ditemukan untuk barang ID: {$idBarang}");
                }

                // Validasi jumlah hilang tidak melebihi jumlah dipinjam
                if ($jumlahHilang > $detailAsli->qty) {
                    throw new \Exception("Jumlah hilang ({$jumlahHilang}) tidak boleh melebihi jumlah dipinjam ({$detailAsli->qty})");
                }

                // 2. Update qty di detail asli
                if ($detailAsli->qty > $jumlahHilang) {
                    // Jika masih ada sisa, kurangi qty
                    DB::table('detail_pinjam')
                        ->where('id_pinjam', $request->id_pinjam)
                        ->where('id_barang', $idBarang)
                        ->where('kategori', 'Pinjam')
                        ->update(['qty' => $detailAsli->qty - $jumlahHilang]);
                } else {
                    // Jika semua hilang, hapus detail asli
                    DB::table('detail_pinjam')
                        ->where('id_pinjam', $request->id_pinjam)
                        ->where('id_barang', $idBarang)
                        ->where('kategori', 'Pinjam')
                        ->delete();
                }

                // 3. Buat detail baru dengan kategori "Hilang"
                Detail::create([
                    'id_pinjam' => $request->id_pinjam,
                    'id_barang' => $idBarang,
                    'qty' => $jumlahHilang,
                    'kategori' => 'Hilang'
                ]);

                // 4. Simpan ke tabel barang_hilang (dengan id_pinjam)
                BarangHilang::create([
                    'id_pinjam' => $request->id_pinjam,
                    'id_peminjam' => $request->id_peminjam,
                    'id_barang' => $idBarang,
                    'jumlah' => $jumlahHilang,
                    'keterangan' => $request->keterangan
                ]);
            }

            // 5. Update status peminjaman menjadi "Dikembalikan"
            $pinjam = Pinjam::find($request->id_pinjam);
            $pinjam->update([
                'status' => 'Dikembalikan',
                'tgl_kembali' => now()
            ]);

            // 6. Kembalikan stok barang yang tidak hilang (qty yang tersisa di detail asli)
            $detailsKembali = Detail::where('id_pinjam', $request->id_pinjam)
                ->where('kategori', 'Pinjam')
                ->where('qty', '>', 0)
                ->get();

            foreach ($detailsKembali as $detail) {
                $barang = Barang::find($detail->id_barang);
                if ($barang) {
                    $barang->stok += $detail->qty;
                    $barang->save();
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Barang hilang berhasil dilaporkan dan status peminjaman diperbarui',
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan laporan barang hilang',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function indexKehilangan()
    {
        $barangHilang = BarangHilang::with(['karyawan', 'barang'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('kehilangan.index', compact('barangHilang'));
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
                'message' => 'Stok ' . $stokTidakCukup[0]['nama_barang'] . ' tidak mencukupi',
                'data' => $stokTidakCukup
            ], 422);
        }

        // Gunakan database transaction untuk keamanan data
        DB::beginTransaction();

        try {
            $isAdmin = session('role') === 'admin';

            // Cek apakah semua barang adalah permintaan (Minta)
            $semuaMinta = collect($request->barang)->every(function($item) {
                return $item['kategori'] === 'Minta';
            });

            // Cek apakah ada barang pinjam
            $adaPinjam = collect($request->barang)->contains(function($item) {
                return $item['kategori'] === 'Pinjam';
            });

            // Tentukan status berdasarkan kondisi
            if ($semuaMinta && !$isAdmin) {
                // User hanya minta barang tanpa pinjam -> langsung Dikembalikan
                $status = 'Dikembalikan';
            } elseif ($adaPinjam && !$isAdmin) {
                // User pinjam barang (bisa mixed dengan minta) -> Menunggu Konfirmasi
                $status = 'Menunggu Konfirmasi';
            } else {
                // Admin -> langsung Dipinjam
                $status = 'Dipinjam';
            }

            $pinjam = Pinjam::create([
                'id_peminjam' => $request->id_peminjam,
                'tgl_pinjam' => $request->tgl_pinjam,
                'status' => $status,
                'keterangan' => $request->keterangan
            ]);

            // Simpan detail peminjaman DAN kurangi stok
            foreach ($request->barang as $item) {
                // Tentukan kategori untuk detail
                $kategoriDetail = $item['kategori'];

                // Jika user dan kategori Minta, ubah ke "Konfirmasi Minta"
                if (!$isAdmin && $item['kategori'] === 'Minta') {
                    $kategoriDetail = 'Konfirmasi Minta';
                }

                // Simpan detail
                Detail::create([
                    'id_pinjam' => $pinjam->id,
                    'id_barang' => $item['id_barang'],
                    'qty' => $item['qty'],
                    'kategori' => $kategoriDetail
                ]);

                // Kurangi stok hanya jika:
                // 1. Admin (apapun kategorinya)
                // 2. Atau kategori Pinjam yang sudah dikonfirmasi
                if ($isAdmin) {
                    $barang = Barang::find($item['id_barang']);
                    $barang->stok -= $item['qty'];
                    $barang->save();
                }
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

    public function konfirmasi($id)
    {
        // Cek role admin
        if (session('role') !== 'admin') {
            return back()->with('error', 'Unauthorized');
        }

        $pinjam = Pinjam::with('detailPeminjaman')->findOrFail($id);

        // Validasi status
        if ($pinjam->status !== 'Menunggu Konfirmasi') {
            return back()->with('error', 'Peminjaman ini sudah dikonfirmasi');
        }

        DB::beginTransaction();
        try {
            // Update status menjadi Dipinjam
            $pinjam->update([
                'status' => 'Dipinjam'
            ]);

            // Kurangi stok barang
            foreach ($pinjam->detailPeminjaman as $detail) {
                $barang = Barang::find($detail->id_barang);
                if ($barang) {
                    $barang->stok -= $detail->qty;
                    $barang->save();
                }
            }

            DB::commit();
            return back()->with('success', 'Peminjaman berhasil dikonfirmasi');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal konfirmasi: ' . $e->getMessage());
        }
    }

    /**
     * Konfirmasi permintaan barang (Minta)
     */
    public function konfirmasiPermintaan($id)
    {
        // Cek role admin
        if (session('role') !== 'admin') {
            return back()->with('error', 'Unauthorized');
        }

        $pinjam = Pinjam::with('detailPeminjaman')->findOrFail($id);

        DB::beginTransaction();
        try {
            // Update detail yang kategorinya "Konfirmasi Minta" menjadi "Minta"
            foreach ($pinjam->detailPeminjaman as $detail) {
                if ($detail->kategori === 'Konfirmasi Minta') {
                    // Update kategori
                    DB::table('detail_pinjam')
                        ->where('id_pinjam', $detail->id_pinjam)
                        ->update(['kategori' => 'Minta']);

                    // Kurangi stok barang
                    $barang = Barang::find($detail->id_barang);
                    if ($barang) {
                        $barang->stok -= $detail->qty;
                        $barang->save();
                    }
                }
            }

            DB::commit();
            return back()->with('success', 'Permintaan barang berhasil dikonfirmasi');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal konfirmasi permintaan: ' . $e->getMessage());
        }
    }
}
