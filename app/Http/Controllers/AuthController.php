<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // ===============================
    // TAMPILAN LOGIN
    // ===============================
    public function showLogin()
    {
        if (Auth::check()) {
            $role = Auth::user()->role;
            
            switch ($role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'resepsionis':
                    return redirect()->route('resepsionis.dashboard');
                case 'owner':
                    return redirect()->route('owner.dashboard');
                case 'pelanggan':
                    return redirect()->route('pelanggan.hotel');
                default:
                    Auth::logout();
                    return redirect()->route('login')->with('error', 'Role tidak dikenali.');
            }
        }

        return view('auth.login');
    }

    // ===============================
    // PROSES LOGIN (SEMUA ROLE)
    // Admin, Resepsionis, Owner, Pelanggan
    // ===============================
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            $role = $user->role;
            
            \Log::info('User logged in', ['email' => $user->email, 'role' => $role, 'remember' => $remember]);
            
            switch ($role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'resepsionis':
                    return redirect()->route('resepsionis.dashboard');
                case 'owner':
                    return redirect()->route('owner.dashboard');
                case 'pelanggan':
                    return redirect()->route('pelanggan.hotel');
                default:
                    Auth::logout();
                    return redirect()->route('login')->with('error', 'Role tidak dikenali.');
            }
        }

        return back()->with('error', 'Email atau password salah!')->withInput();
    }

    // ===============================
    // LOGOUT
    // ===============================
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }

    // ===============================
    // TAMPILAN REGISTER
    // ===============================
    public function showRegister()
    {
        return view('auth.register');
    }

    // ===============================
    // PROSES REGISTER
    // ===============================
    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => "{$request->first_name} {$request->last_name}",
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => 'pelanggan', // default role
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pelanggan.hotel')->with('success', 'Registrasi berhasil! Selamat datang di Augusta Hotels.');
    }

    // ===============================
    // PROFILE EDIT
    // ===============================
    public function editProfile()
    {
        $user = Auth::user();
        
        // Redirect berdasarkan role
        if ($user->role === 'pelanggan') {
            return redirect()->route('pelanggan.profile.edit');
        }
        
        return view('profile.edit', compact('user'));
    }

    // ===============================
    // PROFILE UPDATE
    // ===============================
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'no_telepon' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'no_telepon' => $request->no_telepon,
        ];

        // Handle foto upload
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $filename = time() . '_' . $user->id . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('uploads/profiles'), $filename);
            $data['foto'] = 'uploads/profiles/' . $filename;

            // Delete old foto if exists
            if ($user->foto && file_exists(public_path($user->foto))) {
                unlink(public_path($user->foto));
            }
        }

        $user->update($data);

        return back()->with('success', 'Profile berhasil diperbarui.');
    }

}
