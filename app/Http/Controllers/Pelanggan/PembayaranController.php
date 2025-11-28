<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class PembayaranController extends Controller
{
    /**
     * 🧾 Tampilkan form pembayaran
     */
    public function create($reservasi_id)
    {
        try {
            Log::info('=== CREATE PEMBAYARAN DIPANGGIL ===', ['reservasi_id' => $reservasi_id]);

            $userId = Auth::id();
            if (!$userId) {
                return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
            }

            // Ambil reservasi dulu
            $reservasi = Reservasi::with(['kamar.tipeKamar'])->where('id', $reservasi_id)->firstOrFail();

            // Coba cari pelanggan berdasarkan user_id
            $pelanggan = \App\Models\Pelanggan::where('user_id', $userId)->first();

            // Jika tidak ditemukan, coba cari pelanggan yang terkait dengan reservasi
            if (!$pelanggan) {
                $pelanggan = \App\Models\Pelanggan::find($reservasi->id_pelanggan);

                // Jika kita menemukan pelanggan tapi belum terikat ke user ini, kaitkan agar middleware dan lookup selanjutnya berhasil
                if ($pelanggan && empty($pelanggan->user_id)) {
                    $pelanggan->user_id = $userId;
                    $pelanggan->save();
                    Log::info('Mengaitkan pelanggan id=' . $pelanggan->id . ' dengan user_id=' . $userId . ' (dari pembayaran.create)');
                }
            }

            if (!$pelanggan) {
                return redirect('/')->with('error', 'Akun pelanggan tidak ditemukan.');
            }

            // Pastikan reservasi milik pelanggan ini
            if ($reservasi->id_pelanggan !== $pelanggan->id) {
                return redirect()->route('pelanggan.reservasi.index')
                    ->with('error', 'Reservasi tidak ditemukan pada akun Anda.');
            }

            if (!in_array($reservasi->status, ['pending', 'unpaid'])) {
                return redirect()->route('pelanggan.reservasi.show', $reservasi->id)
                    ->with('error', 'Reservasi ini sudah diproses atau dibayar.');
            }

            return view('pelanggan.pembayaran.create', compact('reservasi'));
        } catch (\Exception $e) {
            Log::error('Error di create pembayaran: ' . $e->getMessage());
            return redirect()->route('pelanggan.reservasi.index')
                ->with('error', 'Terjadi kesalahan saat memuat halaman pembayaran.');
        }
    }

    /**
     * 💳 Proses simpan pembayaran manual
     */
    public function store(Request $request, $reservasi_id)
    {
        Log::info('=== STORE PEMBAYARAN DIPANGGIL ===', [
            'reservasi_id' => $reservasi_id,
            'request_data' => $request->all()
        ]);

        try {
            // Log file presence and meta to help debug client-side returns
            Log::info('STORE PEMBAYARAN: file info', [
                'has_file' => $request->hasFile('bukti_pembayaran'),
                'file' => $request->hasFile('bukti_pembayaran') ? [
                    'originalName' => $request->file('bukti_pembayaran')->getClientOriginalName(),
                    'mimeType' => $request->file('bukti_pembayaran')->getClientMimeType(),
                    'size' => $request->file('bukti_pembayaran')->getSize(),
                ] : null,
            ]);

            // Validate inside try so we can catch validation exceptions and log them
            $validated = $request->validate([
                'metode_pembayaran' => 'required|in:transfer_bank,credit_card,qris',
                'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            DB::beginTransaction();

            $userId = Auth::id();
            if (!$userId) {
                return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
            }

            // Ambil reservasi dulu (tanpa pengecekan kepemilikan), nanti kita pastikan
            $reservasi = Reservasi::where('id', $reservasi_id)->firstOrFail();

            // Cari pelanggan berdasarkan user_id — jika tidak ada, fallback ke pelanggan yang terkait reservasi
            $pelanggan = \App\Models\Pelanggan::where('user_id', $userId)->first();
            if (!$pelanggan) {
                $pelanggan = \App\Models\Pelanggan::find($reservasi->id_pelanggan);
                if ($pelanggan && empty($pelanggan->user_id)) {
                    $pelanggan->user_id = $userId;
                    $pelanggan->save();
                    Log::info('Mengaitkan pelanggan id=' . $pelanggan->id . ' dengan user_id=' . $userId . ' (dari pembayaran.store)');
                }
            }

            if (!$pelanggan) {
                return redirect()->route('pelanggan.reservasi.index')
                    ->with('error', 'Akun pelanggan tidak ditemukan.');
            }

            // Pastikan reservasi milik pelanggan ini dan status masih dapat dibayar
            if ($reservasi->id_pelanggan !== $pelanggan->id) {
                return redirect()->route('pelanggan.reservasi.index')
                    ->with('error', 'Reservasi tidak ditemukan pada akun Anda.');
            }

            if (!in_array($reservasi->status, ['pending', 'unpaid'])) {
                // Jika reservasi sudah dibayar, tetap arahkan ke halaman sukses pembayaran terakhir jika ada
                $lastPembayaran = $reservasi->pembayaran()->latest()->first();
                if ($lastPembayaran) {
                    return redirect()->route('pelanggan.pembayaran.success', $lastPembayaran->id)
                        ->with('info', 'Reservasi ini sudah diproses atau dibayar.');
                }
                return redirect()->route('pelanggan.reservasi.show', $reservasi->id)
                    ->with('error', 'Reservasi ini sudah diproses atau dibayar.');
            }

            // ✅ Pastikan file ada sebelum mencoba upload (mencegah exception yang bikin redirect tanpa pesan)
            if (!$request->hasFile('bukti_pembayaran')) {
                Log::warning('STORE PEMBAYARAN: tidak menemukan file bukti_pembayaran pada request', ['reservasi_id' => $reservasi->id]);
                return redirect()->back()->with('error', 'Bukti pembayaran tidak ditemukan. Silakan unggah file.')->withInput();
            }

            // ✅ Upload bukti pembayaran
            $buktiPath = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

            // ✅ Hitung ulang total pembayaran secara konsisten (subtotal + pajak + biaya admin)
            $checkin = \Carbon\Carbon::parse($reservasi->tgl_checkin);
            $checkout = \Carbon\Carbon::parse($reservasi->tgl_checkout);
            $malam = $checkin->diffInDays($checkout);
            if ($malam < 1) $malam = 1;

            $subtotal = isset($reservasi->subtotal) && (float)$reservasi->subtotal > 0
                ? (float)$reservasi->subtotal
                : ($reservasi->kamar->harga * $malam);

            $pajak = $subtotal * 0.10;
            $biaya_admin = $subtotal * 0.02;
            $computedTotal = $subtotal + $pajak + $biaya_admin;

            // Jika total_harga di tabel reservasis berbeda atau kosong, perbarui agar konsisten
            if (empty($reservasi->total_harga) || (float)$reservasi->total_harga !== (float)$computedTotal) {
                $updateReservasi = ['total_harga' => $computedTotal];
                if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'subtotal')) {
                    $updateReservasi['subtotal'] = $subtotal;
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'pajak')) {
                    $updateReservasi['pajak'] = $pajak;
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('reservasis', 'biaya_admin')) {
                    $updateReservasi['biaya_admin'] = $biaya_admin;
                }
                $reservasi->update($updateReservasi);
            }

            // ✅ Simpan ke tabel pembayaran (simpan juga path bukti dan metadata) menggunakan total terhitung
            $pembayaran = Pembayaran::create([
                'id_reservasi' => $reservasi->id,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'jumlah' => $computedTotal,
                'jumlah_bayar' => $computedTotal,
                'status' => 'pending',
                'status_pembayaran' => 'pending',
                'tgl_pembayaran' => now(),
                'bukti_pembayaran' => $buktiPath,
                'nama_pengirim' => $request->input('nama_pengirim'),
                'bank_pengirim' => $request->input('bank_pengirim'),
                'nomor_rekening' => $request->input('nomor_rekening'),
            ]);

            // ✅ Update status reservasi
            $updateData = [
                'status' => 'paid',
                'metode_pembayaran' => $validated['metode_pembayaran'],
            ];

            // Jika tabel reservasis memiliki kolom 'bukti_pembayaran', simpan path juga (safe guard)
            if (Schema::hasColumn('reservasis', 'bukti_pembayaran')) {
                $updateData['bukti_pembayaran'] = $buktiPath;
            }

            $reservasi->update($updateData);

            DB::commit();

            Log::info('💰 Pembayaran berhasil dikirim', [
                'reservasi_id' => $reservasi->id,
                'pembayaran_id' => $pembayaran->id,
            ]);

            // If request expects JSON (AJAX from our debug fetch), return JSON with redirect URL
            if ($request->wantsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => true,
                    'message' => 'Pembayaran berhasil dikirim! Menunggu verifikasi admin.',
                    'redirect' => route('pelanggan.pembayaran.success', $pembayaran->id),
                ], 200);
            }

            return redirect()
                ->route('pelanggan.pembayaran.success', $pembayaran->id)
                ->with('success', 'Pembayaran berhasil dikirim! Menunggu verifikasi admin.');
        } catch (\Illuminate\Validation\ValidationException $ve) {
            // Log validation errors so we know why browser got redirected back
            Log::warning('VALIDATION ERROR Pembayaran: ' . $ve->getMessage(), [
                'errors' => $ve->errors(),
                'reservasi_id' => $reservasi_id,
            ]);

            return redirect()->back()
                ->withErrors($ve->errors())
                ->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            // Log full exception with trace and request info to diagnose the issue
            Log::error('❌ ERROR Pembayaran: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->except(['bukti_pembayaran']),
                'has_file' => $request->hasFile('bukti_pembayaran'),
            ]);
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyimpan pembayaran. Silakan coba lagi.')
                ->withInput();
        }
    }

    /**
     * ✅ Halaman sukses setelah upload bukti pembayaran
     */
    public function success($id)
    {
        $pembayaran = Pembayaran::with(['reservasi.kamar.tipeKamar', 'reservasi.user'])
            ->where('id', $id)
            ->firstOrFail();

        return view('pelanggan.pembayaran.success', compact('pembayaran'));
    }

    /**
     * 📄 Detail pembayaran pelanggan
     */
    public function show($id)
    {
        $pembayaran = Pembayaran::with(['reservasi.kamar', 'reservasi.user'])
            ->where('id', $id)
            ->firstOrFail();

        return view('pelanggan.pembayaran.show', compact('pembayaran'));
    }

    /**
     * 📥 Download bukti pembayaran
     */
    public function downloadBukti($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $path = $pembayaran->bukti_pembayaran;
        if (!$path) {
            return back()->with('error', 'Bukti pembayaran tidak ditemukan.');
        }

        // Stored on the public disk via store(..., 'public')
        if (!Storage::disk('public')->exists($path)) {
            return back()->with('error', 'File bukti pembayaran tidak ditemukan di storage.');
        }

        $fullPath = Storage::disk('public')->path($path);
        if (!file_exists($fullPath)) {
            return back()->with('error', 'File bukti pembayaran tidak ditemukan di server.');
        }

        return response()->download($fullPath);
    }
}
