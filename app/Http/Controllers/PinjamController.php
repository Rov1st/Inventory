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
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class PinjamController extends Controller
{
    /**
     * Server-Sent Events endpoint for real-time updates
     */
    public function streamUpdates(Request $request)
    {
        return response()->stream(function () {
            set_time_limit(0);

            // Get initial state
            $lastId = Pinjam::max('id') ?? 0;
            $lastUpdateTime = now()->subSeconds(10);

            // Send initial connection message
            echo "data: " . json_encode(['type' => 'connected', 'message' => 'Connected to real-time stream', 'last_id' => $lastId]) . "\n\n";
            if (ob_get_level() > 0) {
                ob_end_flush();
            }
            flush();

            // Keep connection alive and check for updates
            while (true) {
                // Check if connection is still alive
                if (connection_aborted()) {
                    break;
                }

                // Get new transactions since last check
                $newTransactions = Pinjam::with(['karyawan', 'detailPeminjaman.barang'])
                    ->where('id', '>', $lastId)
                    ->orderBy('id', 'asc')
                    ->get();

                if ($newTransactions->isNotEmpty()) {
                    foreach ($newTransactions as $transaction) {
                        $data = $this->formatTransaction($transaction);

                        echo "data: " . json_encode([
                            'type' => 'new_transaction',
                            'data' => $data
                        ]) . "\n\n";

                        flush();

                        $lastId = $transaction->id;
                    }
                }

                // Check for updates to existing transactions (more recent approach)
                $updatedTransactions = Pinjam::with(['karyawan', 'detailPeminjaman.barang'])
                    ->where('updated_at', '>', $lastUpdateTime)
                    ->orderBy('updated_at', 'asc')
                    ->get();

                if ($updatedTransactions->isNotEmpty()) {
                    foreach ($updatedTransactions as $transaction) {
                        $data = $this->formatTransaction($transaction);

                        echo "data: " . json_encode([
                            'type' => 'update_transaction',
                            'data' => $data
                        ]) . "\n\n";

                        flush();
                    }

                    $lastUpdateTime = $updatedTransactions->last()->updated_at;
                }

                // Send heartbeat to keep connection alive
                echo ": heartbeat\n\n";
                flush();

                // Sleep for 1 second before next check
                sleep(1);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'X-Accel-Buffering' => 'no',
            'Connection' => 'keep-alive',
        ]);
    }

    /**
     * Format transaction data for real-time streaming
     */
    private function formatTransaction($transaction)
    {
        $barangPinjam = $transaction->detailPeminjaman->where('kategori', 'Pinjam');
        $barangMinta = $transaction->detailPeminjaman->whereIn('kategori', ['Minta', 'Konfirmasi Minta']);

        $deadline = \Carbon\Carbon::parse($transaction->tgl_pinjam)->addDays(7);
        $isLate = now()->gt($deadline);

        $statusClass = match ($transaction->status) {
            'Menunggu Konfirmasi' => 'menunggu',
            'Dikembalikan' => 'dikembalikan',
            default => $isLate ? 'terlambat' : 'dipinjam'
        };

        $data = [
            'id' => $transaction->id,
            'nama' => $transaction->karyawan->nama_karyawan ?? '-',
            'tgl_pinjam' => $transaction->tgl_pinjam,
            'tgl_kembali' => $transaction->tgl_kembali ?? '-',
            'status' => $transaction->status,
            'status_class' => $statusClass,
            'is_late' => $isLate,
            'updated_at' => $transaction->updated_at->toIso8601String()
        ];

        // Add peminjaman data
        if ($barangPinjam->count() > 0) {
            $data['peminjaman'] = [
                'barang' => $barangPinjam->map(fn($d) => [
                    'nama' => $d->barang->nama_barang,
                    'qty' => $d->qty,
                    'id' => $d->id_barang
                ])->values()->toArray()
            ];
        }

        // Add permintaan data
        if ($barangMinta->count() > 0) {
            $data['permintaan'] = $barangMinta->map(fn($d) => [
                'barang' => $d->barang->nama_barang,
                'qty' => $d->qty,
                'kategori' => $d->kategori
            ])->values()->toArray();
        }

        return $data;
    }

    public function selesaiBarangHilang(Request $request)
    {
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

            $detailPinjam = Detail::where('id_pinjam', $idPinjam)
                ->where('id_barang', $idBarang)
                ->where('kategori', 'Pinjam')
                ->first();

            if ($detailPinjam) {
                DB::table('detail_pinjam')
                    ->where('id_pinjam', $idPinjam)
                    ->where('id_barang', $idBarang)
                    ->where('kategori', 'Pinjam')
                    ->update(['qty' => $detailPinjam->qty + $jumlahHilang]);

                DB::table('detail_pinjam')
                    ->where('id_pinjam', $idPinjam)
                    ->where('id_barang', $idBarang)
                    ->where('kategori', 'Hilang')
                    ->delete();
            } else {
                DB::table('detail_pinjam')
                    ->where('id_pinjam', $idPinjam)
                    ->where('id_barang', $idBarang)
                    ->where('kategori', 'Hilang')
                    ->update(['kategori' => 'Pinjam']);
            }

            $barang = Barang::find($idBarang);
            if ($barang) {
                $barang->stok += $jumlahHilang;
                $barang->save();
            }

            DB::table('barang_hilang')
                ->where('id_pinjam', $idPinjam)
                ->where('id_barang', $idBarang)
                ->update(['status' => 'Selesai']);

            // Touch updated_at to trigger SSE
            $pinjam = Pinjam::find($idPinjam);
            $pinjam->touch();

            DB::commit();

            return back()->with('success', 'Barang hilang berhasil dikembalikan dan stok telah diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyelesaikan barang hilang: ' . $e->getMessage());
        }
    }

    public function index()
    {
        // Changed from paginate() to get() - fetch ALL data for client-side pagination
        $items = Pinjam::with(['karyawan', 'detailPeminjaman.barang'])
            ->orderBy('id', 'desc')
            ->get(); // Changed from paginate() to get()

        $hilang = BarangHilang::with(['karyawan', 'barang'])
            ->orderBy('id_pinjam', 'desc')
            ->where('status', 'Belum')
            ->get();

        return view('status_pinjam.index', compact('items', 'hilang'));
    }

    public function indexUser()
    {
        // Changed from paginate() to get() - fetch ALL data for client-side pagination
        $items = Pinjam::with(['karyawan', 'detailPeminjaman.barang'])
            ->whereHas('karyawan', function ($q) {
                $q->where('id_krywn', session('id_krywn'));
            })
            ->orderBy('id', 'desc')
            ->get(); // Changed from paginate() to get()

        $hilang = BarangHilang::with(['karyawan', 'barang'])
            ->whereHas('karyawan', function ($q) {
                $q->where('id_krywn', session('id_krywn'));
            })
            ->where('status', 'Belum')
            ->orderBy('id_pinjam', 'desc')
            ->get();

        return view('status_pinjam.index_user', compact('items', 'hilang'));
    }

    public function kembalikan($id)
    {
        $pinjam = Pinjam::with('detailPeminjaman')->findOrFail($id);

        DB::beginTransaction();

        try {
            $pinjam->update([
                'status' => 'Dikembalikan',
                'tgl_kembali' => now(),
            ]);

            foreach ($pinjam->detailPeminjaman as $detail) {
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

                $detailAsli = Detail::where('id_pinjam', $request->id_pinjam)
                    ->where('id_barang', $idBarang)
                    ->where('kategori', 'Pinjam')
                    ->first();

                if (!$detailAsli) {
                    throw new \Exception("Detail peminjaman tidak ditemukan untuk barang ID: {$idBarang}");
                }

                if ($jumlahHilang > $detailAsli->qty) {
                    throw new \Exception("Jumlah hilang ({$jumlahHilang}) tidak boleh melebihi jumlah dipinjam ({$detailAsli->qty})");
                }

                if ($detailAsli->qty > $jumlahHilang) {
                    DB::table('detail_pinjam')
                        ->where('id_pinjam', $request->id_pinjam)
                        ->where('id_barang', $idBarang)
                        ->where('kategori', 'Pinjam')
                        ->update(['qty' => $detailAsli->qty - $jumlahHilang]);
                } else {
                    DB::table('detail_pinjam')
                        ->where('id_pinjam', $request->id_pinjam)
                        ->where('id_barang', $idBarang)
                        ->where('kategori', 'Pinjam')
                        ->delete();
                }

                Detail::create([
                    'id_pinjam' => $request->id_pinjam,
                    'id_barang' => $idBarang,
                    'qty' => $jumlahHilang,
                    'kategori' => 'Hilang'
                ]);

                BarangHilang::create([
                    'id_pinjam' => $request->id_pinjam,
                    'id_peminjam' => $request->id_peminjam,
                    'id_barang' => $idBarang,
                    'jumlah' => $jumlahHilang,
                    'keterangan' => $request->keterangan
                ]);
            }

            $pinjam = Pinjam::find($request->id_pinjam);
            $pinjam->update([
                'status' => 'Dikembalikan',
                'tgl_kembali' => now()
            ]);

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

    public function create()
    {
        $barang = Barang::all();
        $karyawan = Karyawan::all();
        return view('form.index', compact('barang', 'karyawan'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_peminjam' => 'required|integer',
            'tgl_pinjam' => ['required', 'date', 'after_or_equal:today'],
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

        $barangIds = array_column($request->barang, 'id_barang');
        $uniqueBarangIds = array_unique($barangIds);

        if (count($barangIds) !== count($uniqueBarangIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Barang yang sama tidak boleh dipilih lebih dari satu kali. Silakan tambah jumlah pada barang yang sudah ada.',
            ], 422);
        }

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

        DB::beginTransaction();

        try {
            $isAdmin = session('role') === 'admin';

            $semuaMinta = collect($request->barang)->every(function ($item) {
                return $item['kategori'] === 'Minta';
            });

            $adaPinjam = collect($request->barang)->contains(function ($item) {
                return $item['kategori'] === 'Pinjam';
            });

            if ($semuaMinta && !$isAdmin) {
                $status = 'Dikembalikan';
            } elseif ($adaPinjam && !$isAdmin) {
                $status = 'Menunggu Konfirmasi';
            } else {
                $status = 'Dipinjam';
            }

            $pinjam = Pinjam::create([
                'id_peminjam' => $request->id_peminjam,
                'tgl_pinjam' => $request->tgl_pinjam,
                'status' => $status,
                'keterangan' => $request->keterangan
            ]);

            foreach ($request->barang as $item) {
                $kategoriDetail = $item['kategori'];

                if (!$isAdmin && $item['kategori'] === 'Minta') {
                    $kategoriDetail = 'Konfirmasi Minta';
                }

                Detail::create([
                    'id_pinjam' => $pinjam->id,
                    'id_barang' => $item['id_barang'],
                    'qty' => $item['qty'],
                    'kategori' => $kategoriDetail
                ]);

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
        if (session('role') !== 'admin') {
            return back()->with('error', 'Unauthorized');
        }

        $pinjam = Pinjam::with('detailPeminjaman')->findOrFail($id);

        if ($pinjam->status !== 'Menunggu Konfirmasi') {
            return back()->with('error', 'Peminjaman ini sudah dikonfirmasi');
        }

        DB::beginTransaction();
        try {
            $pinjam->update([
                'status' => 'Dipinjam'
            ]);

            foreach ($pinjam->detailPeminjaman as $detail) {
                $barang = Barang::find($detail->id_barang);
                if ($barang) {
                    $barang->stok -= $detail->qty;
                    $barang->save();
                }
            }

            DB::commit();

            // Buat notifikasi untuk user
            \App\Models\Notifikasi::create([
                'id_pinjam' => $pinjam->id,
                'id_peminjam' => $pinjam->id_peminjam,
                'kategori' => 'Peminjaman Dikonfirmasi',
                'is_read' => 0
            ]);

            return back()->with('success', 'Peminjaman berhasil dikonfirmasi');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal konfirmasi: ' . $e->getMessage());
        }
    }

    public function konfirmasiPermintaan($id)
    {
        if (session('role') !== 'admin') {
            return back()->with('error', 'Unauthorized');
        }

        $pinjam = Pinjam::with('detailPeminjaman')->findOrFail($id);

        DB::beginTransaction();
        try {
            foreach ($pinjam->detailPeminjaman as $detail) {
                if ($detail->kategori === 'Konfirmasi Minta') {
                    DB::table('detail_pinjam')
                        ->where('id_pinjam', $detail->id_pinjam)
                        ->update(['kategori' => 'Minta']);

                    $barang = Barang::find($detail->id_barang);
                    if ($barang) {
                        $barang->stok -= $detail->qty;
                        $barang->save();
                    }
                }
            }

            // Touch updated_at to trigger SSE
            $pinjam->touch();

            DB::commit();

            // Buat notifikasi untuk user
            \App\Models\Notifikasi::create([
                'id_pinjam' => $pinjam->id,
                'id_peminjam' => $pinjam->id_peminjam,
                'kategori' => 'Permintaan Dikonfirmasi',
                'is_read' => 0
            ]);

            return back()->with('success', 'Permintaan barang berhasil dikonfirmasi');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal konfirmasi permintaan: ' . $e->getMessage());
        }
    }
}
