<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth');
    }

    public function login(Request $request)
    {
        // VALIDASI FORM
        $request->validate([
            'id_karyawan' => 'required',
            'password' => 'required'
        ]);

        $idKaryawan = $request->id_karyawan;
        $password   = $request->password;

        $admin = Karyawan::where('id_karyawan', $idKaryawan)
            ->where('role', 'admin')
            ->first();

        if ($admin && Hash::check($password, $admin->password)) {

            session([
                'logged_in' => true,
                'role' => 'admin',
                'id_karyawan' => $admin->id_karyawan,
                'id_krywn' => $admin->id_krywn,
                'nama_karyawan' => $admin->nama_karyawan
            ]);

            return redirect('/tampil-laporan');
        }

        $user = Karyawan::where('id_karyawan', $idKaryawan)
            ->where('role', 'user')
            ->first();

        if ($user && Hash::check($password, $user->password)) {

            session([
                'logged_in' => true,
                'role' => 'user',
                'id_karyawan' => $user->id_karyawan,
                'id_krywn' => $user->id_krywn,
                'nama_karyawan' => $user->nama_karyawan
            ]);

            return redirect('/form');
        }
        return back()->withErrors([
            'password' => 'ID karyawan atau password salah.'
        ]);
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('/login');
    }
}
