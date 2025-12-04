<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // HAPUS PAGINATION LARAVEL, ambil semua data
        $karyawan = Karyawan::query()
            ->when($search, function ($query, $search) {
                return $query->where('nama_karyawan', 'like', '%' . $search . '%')
                    ->orWhere('id_karyawan', 'like', '%' . $search . '%')
                    ->orWhere('jabatan', 'like', '%' . $search . '%')
                    ->orWhere('posisi', 'like', '%' . $search . '%');
            })
            ->orderBy('id_krywn', 'desc')
            ->get(); // GANTI paginate(10) jadi get()

        $editData = null;

        if ($request->has('edit_id')) {
            $editData = Karyawan::find($request->edit_id);
        }

        return view('user.index', compact('karyawan', 'editData'));
    }

    public function store(Request $request)
    {
        Log::info('DEBUG STORE KARYAWAN: REQUEST DATA', $request->all());

        // Validation
        try {
            $validated = $request->validate([
                'id_karyawan' => [
                    'required',
                    'string',
                    'max:25',
                    Rule::unique('karyawan', 'id_karyawan')
                ],
                'nama_karyawan' => 'required|string|max:50',
                'kode_kancab' => 'required|string|max:5',
                'jabatan' => 'required|string|max:25',
                'status_karyawan' => 'required|integer',
                'posisi' => 'required|string|max:20',
                'foto_karyawan' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
                'password' => 'required|string|min:6|max:150',
                'role' => 'required|in:Admin,User',
            ]);

            Log::info('VALIDATED DATA:', $validated);
        } catch (\Exception $e) {
            Log::error('VALIDATION ERROR:', ['error' => $e->getMessage()]);
            return redirect()->back()->withErrors($e->getMessage())->withInput();
        }

        // Handle file upload
        $fotoPath = null;
        if ($request->hasFile('foto_karyawan')) {
            Log::info('Foto ditemukan:', [
                'original_name' => $request->file('foto_karyawan')->getClientOriginalName(),
                'size' => $request->file('foto_karyawan')->getSize()
            ]);

            $file = $request->file('foto_karyawan');
            $filename = time() . '_' . $file->getClientOriginalName();
            $fotoPath = $file->storeAs('karyawan', $filename, 'public');

            Log::info('Foto disimpan di:', ['path' => $fotoPath]);
        } else {
            Log::info('Tidak ada foto yang diupload.');
        }

        try {
            $karyawan = Karyawan::create([
                'id_karyawan' => $validated['id_karyawan'],
                'nama_karyawan' => $validated['nama_karyawan'],
                'kode_kancab' => $validated['kode_kancab'],
                'jabatan' => $validated['jabatan'],
                'status_karyawan' => $validated['status_karyawan'],
                'posisi' => $validated['posisi'],
                'foto_karyawan' => $fotoPath,
                'password' => Hash::make($validated['password']),
                'tgl_entry' => now()->format('Y-m-d'),
                'role' => $validated['role'],
            ]);

            Log::info('KARYAWAN CREATED SUCCESSFULLY', ['id' => $karyawan->id_krywn]);

            return redirect()->route('user.index')->with('created', 'User berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('DATABASE INSERT ERROR:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Hapus foto jika ada error saat insert database
            if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }

            return redirect()->back()
                ->with('error', 'Gagal menambahkan user: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        // Redirect to index with edit_id parameter to show modal
        return redirect()->route('user.index', ['edit_id' => $id]);
    }

    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        // Comprehensive validation
        $validated = $request->validate([
            'id_karyawan' => [
                'required',
                'string',
                'max:25',
                Rule::unique('karyawan', 'id_karyawan')->ignore($id, 'id_krywn')
            ],
            'nama_karyawan' => 'required|string|max:50',
            'kode_kancab' => 'required|string|max:5',
            'jabatan' => 'required|string|max:25',
            'status_karyawan' => 'required|integer',
            'posisi' => 'required|string|max:11',
            'foto_karyawan' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'password' => 'nullable|string|min:6|max:25',
            'role' => 'required|in:Admin,User',
        ], [
            'id_karyawan.required' => 'ID Karyawan wajib diisi',
            'id_karyawan.unique' => 'ID Karyawan sudah terdaftar',
            'nama_karyawan.required' => 'Nama Karyawan wajib diisi',
            'kode_kancab.required' => 'Kode Kancab wajib diisi',
            'jabatan.required' => 'Jabatan wajib diisi',
            'status_karyawan.required' => 'Status Karyawan wajib diisi',
            'posisi.required' => 'Posisi wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
            'role.required' => 'Role wajib dipilih',
            'role.in' => 'Role harus Admin atau User',
            'foto_karyawan.image' => 'File harus berupa gambar',
            'foto_karyawan.mimes' => 'Format gambar harus jpeg, jpg, png, atau webp',
            'foto_karyawan.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        // Prepare update data
        $updateData = [
            'id_karyawan' => $validated['id_karyawan'],
            'nama_karyawan' => $validated['nama_karyawan'],
            'kode_kancab' => $validated['kode_kancab'],
            'jabatan' => $validated['jabatan'],
            'status_karyawan' => $validated['status_karyawan'],
            'posisi' => $validated['posisi'],
            'role' => $validated['role'],
        ];

        // Handle photo upload
        if ($request->hasFile('foto_karyawan')) {
            // Delete old photo if exists
            if ($karyawan->foto_karyawan && Storage::disk('public')->exists($karyawan->foto_karyawan)) {
                Storage::disk('public')->delete($karyawan->foto_karyawan);
            }

            $file = $request->file('foto_karyawan');
            $filename = time() . '_' . $file->getClientOriginalName();
            $updateData['foto_karyawan'] = $file->storeAs('karyawan', $filename, 'public');
        }

        // Update password only if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        // Update karyawan
        $karyawan->update($updateData);

        return redirect()->route('user.index')->with('updated', 'User berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);

        // Check if karyawan has related records in 'pinjam' table
        $hasPinjaman = DB::table('pinjam')
            ->where('id_peminjam', $id)
            ->exists();

        if ($hasPinjaman) {
            return redirect()
                ->route('user.index')
                ->with('error', 'Tidak bisa menghapus: karyawan ini masih memiliki data peminjaman.');
        }

        // Delete photo if exists
        if ($karyawan->foto_karyawan && Storage::disk('public')->exists($karyawan->foto_karyawan)) {
            Storage::disk('public')->delete($karyawan->foto_karyawan);
        }

        // Delete karyawan
        $karyawan->delete();

        return back()->with('deleted', 'User berhasil dihapus.');
    }

    public function changePassword(Request $request)
    {
        try {
            // Validation
            $validated = $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|min:6|max:150',
                'new_password_confirmation' => 'required|same:new_password',
            ], [
                'current_password.required' => 'Password lama harus diisi',
                'new_password.required' => 'Password baru harus diisi',
                'new_password.min' => 'Password baru minimal 6 karakter',
                'new_password_confirmation.required' => 'Konfirmasi password harus diisi',
                'new_password_confirmation.same' => 'Konfirmasi password tidak cocok',
            ]);

            // Get current logged-in user
            $userId = session('id_karyawan');

            // Find karyawan by id_karyawan (bukan id_krywn)
            $karyawan = Karyawan::where('id_karyawan', $userId)->first();

            if (!$karyawan) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan'
                ], 404);
            }

            // Check current password
            if (!Hash::check($validated['current_password'], $karyawan->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password lama tidak sesuai'
                ], 422);
            }

            // Update password
            $karyawan->update([
                'password' => Hash::make($validated['new_password'])
            ]);

            Log::info('Password changed successfully for user: ' . $userId);

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diubah'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Change password error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
