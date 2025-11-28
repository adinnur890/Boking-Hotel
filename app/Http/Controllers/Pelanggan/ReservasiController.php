<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ReservasiController extends Controller
{
    /**
     * Batalkan reservasi (hanya jika status unpaid)
     */
    public function cancel($id)
    {
        $pelanggan = \App\Models\Pelanggan::where('user_id', Auth::id())->first();
        if (!$pelanggan) {
            return redirect()->back()->with('error', 'Akun pelanggan tidak ditemukan.');
        }

        $reservasi = Reservasi::where('id', $id)
            ->where('id_pelanggan', $pelanggan->id)
            ->where('status', 'unpaid')
            ->firstOrFail();

        // Ensure the status matches the database ENUM or VARCHAR type
        $reservasi->update(['status' => 'batal']);

        return redirect()->route('pelanggan.reservasi.index')->with('success', 'Reservasi berhasil dibatalkan.');
    }

    /**
     * Tampilkan form pembuatan reservasi.
     */
    public function create(Request $request)
    {
        // ✅ Pastikan ID kamar valid
        try {
            $request->validate([
                'kamar_id' => 'required|exists:kamars,id',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Redirect ke halaman detail kamar dengan pesan error
            $kamarId = $request->input('kamar_id');
            return redirect()->route('pelanggan.kamar.show', $kamarId)
                ->with('error', 'Kamar tidak ditemukan atau tidak valid.');
        }

        $kamar = Kamar::with('tipeKamar')->findOrFail($request->kamar_id);

        // ✅ Default value jika form kosong
        $checkin = $request->checkin ?? now()->format('Y-m-d');
        $checkout = $request->checkout ?? now()->addDay()->format('Y-m-d');
        $dewasa = $request->dewasa ?? 2;
        $anak = $request->anak ?? 0;

        // ✅ Hitung jumlah malam
        $malam = Carbon::parse($checkin)->diffInDays($checkout);
        if ($malam < 1) $malam = 1;

        // ✅ Auto-fill data pelanggan dari akun login
        $pelanggan = \App\Models\Pelanggan::where('user_id', Auth::id())->first();
        $nama_lengkap = $pelanggan->nama ?? Auth::user()->name ?? '';
        $email = $pelanggan->email ?? Auth::user()->email ?? '';
        $no_telp = $pelanggan->no_telp ?? Auth::user()->no_telepon ?? '';

        return view('pelanggan.reservasi.create', compact(
            'kamar', 'checkin', 'checkout', 'dewasa', 'anak', 'malam',
            'nama_lengkap', 'email', 'no_telp'
        ));
    }

    /**
     * Simpan data reservasi ke database.
     */
    public function store(Request $request)
    {
        try {
            Log::info('=== STORE RESERVASI DIPANGGIL ===');
            Log::info('Request data:', $request->all());

            // ✅ Validasi form input - HANYA field yang benar-benar digunakan
            $validated = $request->validate([
                'kamar_id' => 'required|exists:kamars,id',
                'nama_lengkap' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'no_telp' => 'required|string|max:20',
                'checkin' => 'required|date|date_format:Y-m-d',
                'checkout' => 'required|date|date_format:Y-m-d|after:checkin',
                'dewasa' => 'required|integer|min:1|max:6',
                'anak' => 'nullable|integer|min:0|max:4',
                'no_ktp' => 'nullable|string|max:32',
                'permintaan_khusus' => 'nullable|string|max:500',
                'agree' => 'accepted',
            ], [
                'agree.accepted' => 'Anda harus menyetujui Syarat & Ketentuan.',
                'checkout.after' => 'Tanggal checkout harus setelah tanggal checkin.',
            ]);

            Log::info('Validasi OK ✅');
            Log::info('Data tervalidasi:', $validated);

            // ✅ Ambil data kamar
            $kamar = Kamar::findOrFail($validated['kamar_id']);

            // ✅ Hitung durasi & total harga
            $checkinDate = Carbon::parse($validated['checkin']);
            $checkoutDate = Carbon::parse($validated['checkout']);
            $malam = $checkinDate->diffInDays($checkoutDate);
            if ($malam < 1) $malam = 1;

            $dewasa = (int)($validated['dewasa'] ?? 2);
            $anak = (int)($validated['anak'] ?? 0);
            $jumlahTamu = $dewasa + $anak;

                $subtotal = $kamar->harga * $malam;
                $pajak = $subtotal * 0.10;
                $biaya_admin = $subtotal * 0.02; // Otomatis 2% dari subtotal
                $total = $subtotal + $pajak + $biaya_admin;

            // ✅ Pastikan ada record Pelanggan yang terkait dengan user saat ini
            $authUser = Auth::user();
            $pelangganModel = null;
            if ($authUser) {
                $pelangganModel = \App\Models\Pelanggan::where('user_id', $authUser->id)->first();
            }

            // Jika tidak ditemukan, coba cari berdasarkan email yang diisi di form
            if (!$pelangganModel && isset($validated['email'])) {
                $pelangganModel = \App\Models\Pelanggan::where('email', $validated['email'])->first();

                // Jika ditemukan pelanggan berdasarkan email tapi belum terikat ke user saat ini,
                // sambungkan agar langkah pembayaran dapat menemukan akun pelanggan menggunakan user_id.
                if ($pelangganModel && $authUser && empty($pelangganModel->user_id)) {
                    $pelangganModel->user_id = $authUser->id;
                    $pelangganModel->save();
                    Log::info('Mengaitkan pelanggan id=' . $pelangganModel->id . ' dengan user_id=' . $authUser->id);
                }
            }

            // Jika masih tidak ada, buat pelanggan sederhana agar FK tidak gagal
            if (!$pelangganModel) {
                $pelangganModel = \App\Models\Pelanggan::create([
                    'user_id' => $authUser->id ?? null,
                    'nama' => $validated['nama_lengkap'] ?? ($authUser->name ?? 'Pelanggan'),
                    'email' => $validated['email'] ?? ($authUser->email ?? 'pelanggan+' . uniqid() . '@example.local'),
                    'password' => bcrypt(uniqid()),
                    'no_telp' => $validated['no_telp'] ?? null,
                ]);
                Log::info('Pelanggan otomatis dibuat, ID: ' . $pelangganModel->id);
            }

            // ✅ Data reservasi siap disimpan - tambahkan field dasar
            $reservasiData = [
                'kode_booking' => 'BOOK' . strtoupper(uniqid()),
                'id_pelanggan' => $pelangganModel->id,
                'id_kamar' => $validated['kamar_id'],
                'tgl_checkin' => $validated['checkin'],
                'tgl_checkout' => $validated['checkout'],
                'jumlah_tamu' => $jumlahTamu,
                'total_harga' => $total,
                'status' => 'unpaid',
            ];

            // Tambahkan kolom opsional hanya jika tabel memiliki kolom tersebut
            if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'tgl_reservasi')) {
                $reservasiData['tgl_reservasi'] = Carbon::now()->format('Y-m-d H:i:s');
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'jumlah_dewasa')) {
                $reservasiData['jumlah_dewasa'] = $dewasa;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'jumlah_anak')) {
                $reservasiData['jumlah_anak'] = $anak;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'nama_pemesan')) {
                $reservasiData['nama_pemesan'] = $validated['nama_lengkap'] ?? ($authUser->name ?? null);
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'email_pemesan')) {
                $reservasiData['email_pemesan'] = $validated['email'] ?? ($authUser->email ?? null);
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'no_telepon_pemesan')) {
                $reservasiData['no_telepon_pemesan'] = $validated['no_telp'] ?? null;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'catatan_tambahan')) {
                $reservasiData['catatan_tambahan'] = $validated['permintaan_khusus'] ?? null;
            }

            // Optional numeric/monetary fields
            if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'subtotal')) {
                $reservasiData['subtotal'] = $subtotal;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'pajak')) {
                $reservasiData['pajak'] = $pajak;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'biaya_admin')) {
                $reservasiData['biaya_admin'] = $biaya_admin;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'no_ktp')) {
                $reservasiData['no_ktp'] = isset($validated['no_ktp']) ? $validated['no_ktp'] : '';
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'permintaan_khusus')) {
                $reservasiData['permintaan_khusus'] = $validated['permintaan_khusus'] ?? null;
            }

            Log::info('Data Siap Simpan:', $reservasiData);

            // ✅ Simpan ke database
            $reservasi = Reservasi::create($reservasiData);

            Log::info('Reservasi Sukses Dibuat 🎉 ID: ' . $reservasi->id);

            // ✅ Redirect langsung ke halaman pembayaran (gunakan nama parameter eksplisit)
            return redirect()
                ->route('pelanggan.pembayaran.create', ['reservasi_id' => $reservasi->id])
                ->with('success', 'Reservasi berhasil dibuat! Silakan lanjut ke pembayaran.');

        } catch (\Exception $e) {
            Log::error('❌ ERROR STORE RESERVASI: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            // Redirect balik dengan pesan error yang jelas
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan reservasi: ' . $e->getMessage());
        }
    }

    /**
     * Halaman konfirmasi reservasi.
     */
    public function konfirmasi($id)
    {
        $pelanggan = \App\Models\Pelanggan::where('user_id', Auth::id())->first();
        if (!$pelanggan) {
              return redirect('/')->with('error', 'Akun pelanggan tidak ditemukan.');
        }

        $reservasi = Reservasi::with(['kamar.tipeKamar'])
            ->where('id', $id)
            ->where('id_pelanggan', $pelanggan->id)
            ->firstOrFail();

        return view('pelanggan.reservasi.konfirmasi', compact('reservasi', 'pelanggan'));
    }

    /**
     * Daftar semua reservasi pelanggan.
     */
    public function index()
    {
        $pelanggan = \App\Models\Pelanggan::where('user_id', Auth::id())->first();
        if (!$pelanggan) {
            return redirect('/')->with('error', 'Akun pelanggan tidak ditemukan.');
        }

        $status = request('status', 'semua');
        $query = Reservasi::with(['kamar.tipeKamar'])
            ->where('id_pelanggan', $pelanggan->id);

        if ($status === 'terkonfirmasi') {
            $query->whereIn('status', ['confirmed', 'paid']);
        } elseif ($status === 'dibatalkan') {
            $query->where('status', 'cancelled');
        }

        $reservasis = $query->latest()->get();

        return view('pelanggan.riwayat', compact('reservasis', 'status'));
    }

    /**
     * Detail 1 reservasi pelanggan.
     */
    public function show($id)
    {
        $pelanggan = \App\Models\Pelanggan::where('user_id', Auth::id())->first();
        if (!$pelanggan) {
            return redirect()->back()->with('error', 'Akun pelanggan tidak ditemukan.');
        }

        $reservasi = Reservasi::with(['kamar.tipeKamar'])
            ->where('id', $id)
            ->where('id_pelanggan', $pelanggan->id)
            ->firstOrFail();

        return view('pelanggan.reservasi.show', compact('reservasi'));
    }

    /**
     * Generate invoice untuk reservasi.
     */
    public function invoice($id)
    {
        $pelanggan = \App\Models\Pelanggan::where('user_id', Auth::id())->first();
        if (!$pelanggan) {
            return redirect()->back()->with('error', 'Akun pelanggan tidak ditemukan.');
        }

        $reservasi = Reservasi::with(['kamar.tipeKamar', 'pembayaran'])
            ->where('id', $id)
            ->where('id_pelanggan', $pelanggan->id)
            ->firstOrFail();

        // Hitung detail harga: gunakan subtotal yang tersimpan bila ada, lalu
        // hitung pajak dan biaya admin dari subtotal untuk memastikan konsistensi.
        $checkin = Carbon::parse($reservasi->tgl_checkin);
        $checkout = Carbon::parse($reservasi->tgl_checkout);
        $malam = $checkin->diffInDays($checkout);
        if ($malam < 1) $malam = 1;

        // Baseline subtotal: prioritas ke nilai yang tersimpan di reservasi, fallback ke harga kamar * malam
        $subtotal = isset($reservasi->subtotal) && (float)$reservasi->subtotal > 0
            ? (float)$reservasi->subtotal
            : ($reservasi->kamar->harga * $malam);

        // Selalu hitung pajak dan biaya_admin dari subtotal (10% dan 2%) — ini mencegah
        // inkonsistensi jika kolom biaya_admin di DB berisi nilai keliru.
        $pajak = $subtotal * 0.10;
        $biaya_admin = $subtotal * 0.02;

        // Total: gunakan total_harga yang tersimpan jika ada (mungkin sudah termasuk diskon/penyesuaian),
        // jika tidak, hitung dari subtotal + pajak + biaya_admin.
        $total = isset($reservasi->total_harga) && (float)$reservasi->total_harga > 0
            ? (float)$reservasi->total_harga
            : ($subtotal + $pajak + $biaya_admin);

        return view('pelanggan.reservasi.invoice', compact('reservasi', 'malam', 'subtotal', 'pajak', 'biaya_admin', 'total'));
    }
}
