<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthOwner
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (Auth::user()->role !== 'owner') {
            return $this->redirectToDashboard(Auth::user()->role);
        }

        return $next($request);
    }

    private function redirectToDashboard($role)
    {
        return match($role) {
            'admin' => redirect('/admin/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman owner.'),
            'resepsionis' => redirect('/resepsionis/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman owner.'),
            'pelanggan' => redirect('/pelanggan/kamar')->with('info', 'Silakan pilih kamar untuk melakukan pemesanan.'),
            default => redirect('/login')->with('error', 'Role tidak dikenali.'),
        };
    }
}
