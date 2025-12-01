<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Jika belum login
        if (!session()->has('logged_in')) {
            return redirect('/login');
        }

        // Role user
        $userRole = session('role');

        // Jika role user tidak ada di daftar role yang diizinkan
        if (!in_array($userRole, $roles)) {
            abort(403, 'Anda tidak punya akses.');
        }

        return $next($request);
    }
}
