<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthResepsionis
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (Auth::user()->role !== 'resepsionis') {
            return $this->redirectToDashboard(Auth::user()->role);
        }

        return $next($request);
    }

    private function redirectToDashboard($role)
    {
        return match($role) {
            'admin' => redirect('/admin/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman resepsionis.'),
            'pelanggan' => redirect('/pelanggan/kamar')->with('info', 'Silakan pilih kamar untuk melakukan pemesanan.'),
            'owner' => redirect('/owner/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman resepsionis.'),
            default => redirect('/login')->with('error', 'Role tidak dikenali.'),
        };
    }
}
