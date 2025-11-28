<?php

namespace App\Http\Controllers\Pelanggan; // ✅ Huruf besar sesuai folder PSR-4

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Reservasi;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    /**
     * 🔹 Tampilkan profil pelanggan
     */
    public function index()
    {
        $user = Auth::user();
        return view('pelanggan.profile.index', compact('user'));
    }

    /**
     * 🔹 Form edit profil
     */
    public function edit()
    {
        $user = Auth::user();
        return view('pelanggan.profile.edit', compact('user'));
    }

    /**
     * 🔹 Update profil pelanggan
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $user->id,
            'no_telp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
            'foto'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Handle foto upload
            if ($request->hasFile('foto')) {
                $foto = $request->file('foto');
                $filename = 'profile_' . $user->id . '_' . time() . '.' . $foto->getClientOriginalExtension();
                $path = $foto->storeAs('uploads/profile', $filename, 'public');
                $user->foto = 'storage/' . $path;
            }

            // Update tabel users
            $user->name = $request->nama;
            $user->email = $request->email;
            $user->no_telepon = $request->no_telp;
            $user->save();

            // Update tabel pelanggan jika ada
            $pelanggan = Pelanggan::where('user_id', $user->id)->first();
            if ($pelanggan) {
                $pelanggan->nama = $request->nama;
                $pelanggan->email = $request->email;
                $pelanggan->no_telp = $request->no_telp;
                $pelanggan->alamat = $request->alamat;
                $pelanggan->save();
            }

            return redirect()->route('pelanggan.profile.edit')
                ->with('success', 'Profil berhasil diperbarui.');

        } catch (\Exception $e) {
            Log::error('ProfileController@update Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal memperbarui profil.')
                         ->withInput();
        }
    }

    /**
     * 🔹 Form ubah password
     */
    public function editPassword()
    {
        return view('pelanggan.profile.edit-password');
    }

    /**
     * 🔹 Update password pelanggan
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Password saat ini harus diisi.',
            'new_password.required' => 'Password baru harus diisi.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user();

        // Cek password saat ini
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        try {
            // Update password di tabel users
            $user->password = Hash::make($request->new_password);
            $user->save();

            // Update juga di tabel pelanggans jika ada
            $pelanggan = Pelanggan::where('user_id', $user->id)->first();
            if ($pelanggan) {
                $pelanggan->password = Hash::make($request->new_password);
                $pelanggan->save();
            }

            return redirect()->route('pelanggan.profile.edit')
                ->with('success', 'Password berhasil diperbarui.');

        } catch (\Exception $e) {
            Log::error('ProfileController@updatePassword Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal memperbarui password: ' . $e->getMessage());
        }
    }

    /**
     * 🔹 Riwayat reservasi pelanggan
     */
    public function bookingHistory()
    {
        $user = Auth::user();

        $reservasis = Reservasi::where('id_pelanggan', $user->id)
            ->with(['kamar.tipeKamar'])
            ->orderByDesc('created_at')
            ->get();

        return view('pelanggan.profile.booking-history', compact('reservasis'));
    }

    /**
     * 🔹 Form preferensi pelanggan
     */
    public function preferences()
    {
        $user = Auth::user();
        return view('pelanggan.profile.preferences', compact('user'));
    }

    /**
     * 🔹 Update preferensi pelanggan
     */
    public function updatePreferences(Request $request)
    {
        $request->validate([
            'preferensi_tipe_kamar' => 'nullable|string|max:255',
            'preferensi_lantai'     => 'nullable|integer|min:1|max:20',
            'preferensi_sarapan'    => 'nullable|boolean',
            'preferensi_smoking'    => 'nullable|boolean',
            'preferensi_wifi'       => 'nullable|boolean',
            'notifikasi_email'      => 'nullable|boolean',
            'notifikasi_sms'        => 'nullable|boolean',
        ]);

        $user = Auth::user();
        // Pastikan $user adalah instance Eloquent
        if (!($user instanceof \App\Models\User)) {
            $user = \App\Models\User::find($user->id);
        }

        try {
            $user->update([
                'preferensi_tipe_kamar' => $request->preferensi_tipe_kamar,
                'preferensi_lantai'     => $request->preferensi_lantai,
                'preferensi_sarapan'    => $request->preferensi_sarapan ?? false,
                'preferensi_smoking'    => $request->preferensi_smoking ?? false,
                'preferensi_wifi'       => $request->preferensi_wifi ?? false,
                'notifikasi_email'      => $request->notifikasi_email ?? false,
                'notifikasi_sms'        => $request->notifikasi_sms ?? false,
            ]);

            return redirect()->route('pelanggan.profile.preferences')
                ->with('success', 'Preferensi berhasil diperbarui.');

        } catch (\Exception $e) {
            Log::error('ProfileController@updatePreferences Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal memperbarui preferensi: ' . $e->getMessage())
                         ->withInput();
        }
    }
}
