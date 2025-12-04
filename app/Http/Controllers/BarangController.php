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

        $barangList = Barang::query()
            ->when($search, function ($query, $search) {
                return $query->where('nama_barang', 'like', '%' . $search . '%');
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

        return view('barang.index', compact('barangList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|unique:barang,nama_barang',
            'stok' => 'required|integer|min:0',
            'min_stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'kategori' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.unique' => 'Nama barang tersebut sudah ada, silakan gunakan nama lain.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'min_stok.required' => 'Min stok wajib diisi.',
            'min_stok.min' => 'Min stok tidak boleh kurang dari 0.',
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
        Barang::findOrFail($id)->delete();
        return back()->with('deleted', 'Barang berhasil dihapus.');
    }

    // ========== NOTIFIKASI ENDPOINTS ==========

    /**
     * Endpoint untuk mengecek barang yang hampir habis atau habis
     * Dipanggil via AJAX setiap beberapa detik
     */
    // ========== NOTIFIKASI ENDPOINTS ==========

    /**
     * Endpoint untuk mengecek barang yang hampir habis atau habis
     * Dipanggil via AJAX setiap beberapa detik
     */
    public function checkNotifications(Request $request)
    {
        // Barang kritis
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

        // Peminjaman menunggu konfirmasi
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

        // Gabungkan dan urutkan berdasarkan timestamp (terbaru di akhir)
        $allNotifications = $barangKritis->concat($peminjamanMenunggu)
            ->sortBy('timestamp')
            ->values();

        return response()->json([
            'success' => true,
            'count' => $allNotifications->count(),
            'notifications' => $allNotifications
        ]);
    }
}
