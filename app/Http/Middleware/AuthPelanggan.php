<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthPelanggan
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (Auth::user()->role !== 'pelanggan') {
            return $this->redirectToDashboard(Auth::user()->role);
        }

        return $next($request);
    }

    private function redirectToDashboard($role)
    {
        return match($role) {
            'admin' => redirect('/admin/dashboard')->with('info', 'Anda sudah login sebagai Admin.'),
            'resepsionis' => redirect('/resepsionis/dashboard')->with('info', 'Anda sudah login sebagai Resepsionis.'),
            'owner' => redirect('/owner/dashboard')->with('info', 'Anda sudah login sebagai Owner.'),
            default => redirect('/login')->with('error', 'Role tidak dikenali.'),
        };
    }
}
