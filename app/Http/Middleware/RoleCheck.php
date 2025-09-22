<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  ...$roles  roles yg diperbolehkan
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Pastikan sudah login
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        // Ambil role user yang sedang login
        $userRole = Auth::user()->role;

        // Cek apakah role user ada di daftar roles yang diizinkan
        if (! in_array($userRole, $roles)) {
            // Jika tidak sesuai -> tolak akses
            abort(403, 'Anda tidak punya akses ke halaman ini.');
        }

        // Jika lolos, lanjutkan request
        return $next($request);
    }
}
