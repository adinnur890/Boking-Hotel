<?php
namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class ReceptionistAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('resepsionis.login');
    }

    public function login(Request $request)
    {
        Log::info('=== LOGIN ATTEMPT STARTED ===');
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        Log::info('Credentials submitted:', $credentials);

        // CEK DATA DI DATABASE
        $user = DB::table('users')->where('email', $credentials['email'])->first();
        Log::info('User from database:', (array)$user);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            Log::info('Login BERHASIL - User:', ['id' => $user->id, 'email' => $user->email, 'role' => $user->role]);
            if ($user->role === 'resepsionis') {
                Log::info('Redirecting to resepsionis dashboard');
                return redirect()->route('resepsionis.dashboard');
            } else {
                Log::warning('User role is not receptionist:', ['role' => $user->role]);
                Auth::logout();
                return back()->withErrors(['email' => 'Hanya resepsionis yang boleh login di sini.']);
            }
        } else {
            Log::error('Login GAGAL - Auth attempt returned false');
            Log::error('Possible causes: wrong password, user not found, etc.');
        }
        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('receptionist.login');
    }
}
