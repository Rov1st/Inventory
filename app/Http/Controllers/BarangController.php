<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $jenis = $request->get('jenis');

        $barangList = Barang::query()
            ->when($search, function ($query, $search) {
                return $query->where('nama_barang', 'like', '%' . $search . '%');
            })
            ->when($jenis, function ($query, $jenis) {
                return $query->where('jns_barang', $jenis);
            })
            ->get()
            ->map(function ($b) {
                $b->status_color = match ($b->status) {
                    'Tersedia' => 'success',
                    'Habis' => 'danger',
                    'Hampir Habis' => 'warning',
                    default => 'secondary'
                };
                return $b;
            });

        // Load jenisBarang for the filter and CRUD
        $jenisBarang = \App\Models\JenisBarang::orderBy('nama', 'asc')->get();

        return view('barang.index', compact('barangList', 'jenisBarang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|unique:barang,nama_barang',
            'stok' => 'required|integer|min:0',
            'min_stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'kategori' => 'nullable|string',
            'jns_barang' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.unique' => 'Nama barang tersebut sudah ada, silakan gunakan nama lain.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'min_stok.required' => 'Min stok wajib diisi.',
            'min_stok.min' => 'Min stok tidak boleh kurang dari 0.',
            'jns_barang.required' => 'Jenis barang wajib dipilih.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus PNG, JPG, JPEG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.'
        ]);

        // Logika status berdasarkan stok dan min_stok
        if ($request->stok == 0) {
            $status = 'Habis';
        } elseif ($request->stok <= $request->min_stok) {
            $status = 'Hampir Habis';
        } else {
            $status = 'Tersedia';
        }

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('barang', 'public');
        }

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'min_stok' => $request->min_stok,
            'gambar' => $gambarPath,
            'keterangan' => $request->keterangan,
            'kategori' => $request->kategori,
            'jns_barang' => $request->jns_barang,
            'status' => $status
        ]);

        return redirect()->route('barang.index')->with('created', 'Barang berhasil ditambahkan.');
    }

    public function edit($id): View
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string',
            'stok'        => 'required|integer|min:0',
            'min_stok'    => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'keterangan'   => 'nullable|string',
            'kategori' => 'nullable|string',
            'jns_barang' => 'nullable|string',
        ], [
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus PNG, JPG, JPEG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
            'min_stok.required' => 'Min stok wajib diisi.',
            'min_stok.min' => 'Min stok tidak boleh kurang dari 0.',
        ]);

        $barang = Barang::findOrFail($id);

        // Proses gambar baru (jika ada)
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($barang->gambar && Storage::exists('public/' . $barang->gambar)) {
                Storage::delete('public/' . $barang->gambar);
            }

            // Simpan gambar baru
            $path = $request->file('gambar')->store('barang', 'public');
            $validated['gambar'] = $path;
        }

        // Logika status otomatis berdasarkan stok dan min_stok
        if ($validated['stok'] == 0) {
            $validated['status'] = 'Habis';
        } elseif ($validated['stok'] <= $validated['min_stok']) {
            $validated['status'] = 'Hampir Habis';
        } else {
            $validated['status'] = 'Tersedia';
        }

        $barang->update($validated);

        return redirect()->route('barang.index')->with('updated', 'Barang berhasil diedit!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        // Hapus gambar jika ada
        if ($barang->gambar && Storage::exists('public/' . $barang->gambar)) {
            Storage::delete('public/' . $barang->gambar);
        }

        $barang->delete();

        return back()->with('deleted', 'Barang berhasil dihapus.');
    }

    // ========== NOTIFIKASI ENDPOINTS ==========

    /**
     * Endpoint untuk mengecek barang yang hampir habis atau habis
     * Dipanggil via AJAX setiap beberapa detik
     */
    public function checkNotifications(Request $request)
    {
        // Barang kritis (existing)
        $barangKritis = Barang::whereIn('status', ['Hampir Habis', 'Habis'])
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($b) {
                return [
                    'type' => 'stok',
                    'id' => $b->id,
                    'nama_barang' => $b->nama_barang,
                    'stok' => $b->stok,
                    'min_stok' => $b->min_stok,
                    'status' => $b->status,
                    'updated_at' => $b->updated_at->diffForHumans(),
                    'timestamp' => $b->updated_at->timestamp
                ];
            });

        // Peminjaman menunggu konfirmasi (existing)
        $peminjamanMenunggu = \App\Models\Pinjam::with('karyawan')
            ->where('status', 'Menunggu Konfirmasi')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($p) {
                return [
                    'type' => 'peminjaman',
                    'id' => $p->id,
                    'nama_peminjam' => $p->karyawan->nama_karyawan,
                    'tgl_pinjam' => $p->tgl_pinjam,
                    'status' => 'Menunggu Konfirmasi',
                    'updated_at' => $p->created_at->diffForHumans(),
                    'timestamp' => $p->created_at->timestamp
                ];
            });

        // ========== PERMINTAAN BARANG MENUNGGU KONFIRMASI (BARU) ==========
        $permintaanMenunggu = \App\Models\Pinjam::with(['karyawan', 'detailPeminjaman.barang'])
            ->where('status', 'Dikembalikan')
            ->whereHas('detailPeminjaman', function ($query) {
                $query->where('kategori', 'Konfirmasi Minta');
            })
            ->orderBy('created_at', 'desc')
            ->get()
            ->flatMap(function ($pinjam) {
                return $pinjam->detailPeminjaman
                    ->where('kategori', 'Konfirmasi Minta')
                    ->map(function ($detail) use ($pinjam) {
                        return [
                            'type' => 'permintaan',
                            'id' => $detail->id,
                            'id_pinjam' => $pinjam->id,
                            'nama_peminjam' => $pinjam->karyawan->nama_karyawan ?? 'Unknown',
                            'nama_barang' => $detail->barang->nama_barang ?? 'Unknown',
                            'qty' => $detail->qty,
                            'status' => 'Konfirmasi Minta',
                            'updated_at' => $pinjam->created_at->diffForHumans(),
                            'timestamp' => $pinjam->created_at->timestamp
                        ];
                    });
            });

        // Gabungkan semua notifikasi dan urutkan
        $allNotifications = $barangKritis->map(function ($item) {
            $item['priority'] = 1;
            return $item;
        })
            ->concat($peminjamanMenunggu->map(function ($item) {
                $item['priority'] = 2;
                return $item;
            }))
            ->concat($permintaanMenunggu->map(function ($item) {
                $item['priority'] = 3;
                return $item;
            }))
            ->sortBy([
                ['priority', 'asc'],
                ['timestamp', 'desc']
            ])
            ->values();

        return response()->json([
            'success' => true,
            'count' => $allNotifications->count(),
            'notifications' => $allNotifications
        ]);
    }

    // Notifikasi User
    public function checkNotificationsUser(Request $request)
    {
        $idUser = session('id_krywn');

        $notifications = \App\Models\Notifikasi::with(['peminjaman.detailPeminjaman.barang'])
            ->where('id_peminjam', $idUser)
            ->where('is_read', 0)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($notif) {
                return [
                    'id' => $notif->id,
                    'type' => 'user_notif',
                    'kategori' => $notif->kategori,
                    'id_pinjam' => $notif->id_pinjam,
                    'updated_at' => $notif->created_at->diffForHumans(),
                    'timestamp' => $notif->created_at->timestamp
                ];
            });

        return response()->json([
            'success' => true,
            'count' => $notifications->count(),
            'notifications' => $notifications
        ]);
    }

    // Mark notification as read
    public function markNotificationRead($idPinjam)
    {
        $updated = \App\Models\Notifikasi::where('id_pinjam', $idPinjam)
            ->where('id_peminjam', session('id_krywn'))
            ->where('is_read', 0)
            ->update(['is_read' => 1]);

        if ($updated) {
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 404);
    }
}
