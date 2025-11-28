<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle($request, Closure $next, ...$guards)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Redirect hanya jika user di halaman login/register
            if ($request->is('login') || $request->is('register')) {
                return match ($user->role) {
                    'admin'       => redirect()->route('admin.dashboard'),
                    'resepsionis' => redirect()->route('resepsionis.dashboard'),
                    'owner'       => redirect()->route('owner.dashboard'),
                    'pelanggan'   => redirect()->route('pelanggan.hotel'),
                    default       => redirect()->route('login')->with('error', 'Role tidak dikenali.'),
                };
            }
        }

        return $next($request);
    }
}
