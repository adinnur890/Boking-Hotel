<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ✅ Import Controller
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KamarController as AdminKamarController;
use App\Http\Controllers\Admin\PermintaanKhususController as AdminPermintaanKhususController;
use App\Http\Controllers\Resepsionis\ReservasiController as ResepsionisReservasiController;

use App\Http\Controllers\Pelanggan\PelangganController;
use App\Http\Controllers\Pelanggan\ProfileController;
use App\Http\Controllers\Pelanggan\KamarController as PelangganKamarController;
use App\Http\Controllers\Pelanggan\ReservasiController as PelangganReservasiController;
use App\Http\Controllers\Pelanggan\PermintaanKhususController as PelangganPermintaanKhususController;
use App\Http\Controllers\Pelanggan\PembayaranController as PelangganPembayaranController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Resepsionis\DashboardController as ResepsionisDashboardController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;

/*
|--------------------------------------------------------------------------
| ROOT (Halaman Awal)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (Auth::check() && Auth::user()->role !== 'pelanggan') {
        return match (Auth::user()->role) {
            'admin'       => redirect()->route('admin.dashboard'),
            'resepsionis' => redirect()->route('resepsionis.dashboard'),
            'owner'       => redirect()->route('owner.dashboard'),
            default       => redirect()->route('login'),
        };
    }
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION (Login & Register)
|--------------------------------------------------------------------------
*/
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->name('login.proses');
    Route::post('/logout', 'logout')->name('logout');
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->name('register.proses');
});

// Resepsionis Login (using AuthController for now)
Route::get('/receptionist/login', [AuthController::class, 'showLogin'])->name('receptionist.login');
Route::post('/receptionist/login', [AuthController::class, 'login'])->name('receptionist.login.submit');
Route::post('/receptionist/logout', [AuthController::class, 'logout'])->name('receptionist.logout');

/*
|--------------------------------------------------------------------------
| PROFILE ROUTES (Global untuk semua user)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'auth.admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ✅ GUEST MANAGEMENT - DIPINDAHKAN KE SINI (tanpa auth.admin)
    Route::resource('guests', GuestController::class);

    // Manage Pelanggan
    Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
        Route::get('/', [AdminController::class, 'indexPelanggan'])->name('index');
        Route::get('/create', [AdminController::class, 'createPelanggan'])->name('create');
        Route::post('/', [AdminController::class, 'storePelanggan'])->name('store');
        Route::get('/{id}/edit', [AdminController::class, 'editPelanggan'])->name('edit');
        Route::put('/{id}', [AdminController::class, 'updatePelanggan'])->name('update');
        Route::delete('/{id}', [AdminController::class, 'destroyPelanggan'])->name('destroy');
        Route::get('/{id}', [AdminController::class, 'showPelanggan'])->name('show');
    });

    // Manage Resepsionis
    Route::prefix('resepsionis')->name('resepsionis.')->group(function () {
        Route::get('/', [AdminController::class, 'indexResepsionis'])->name('index');
        Route::get('/create', [AdminController::class, 'createResepsionis'])->name('create');
        Route::post('/', [AdminController::class, 'storeResepsionis'])->name('store');
        Route::get('/{id}/edit', [AdminController::class, 'editResepsionis'])->name('edit');
        Route::put('/{id}', [AdminController::class, 'updateResepsionis'])->name('update');
        Route::delete('/{id}', [AdminController::class, 'destroyResepsionis'])->name('destroy');
        Route::get('/{id}', [AdminController::class, 'showResepsionis'])->name('show');
    });

    // Kamar Management
    Route::resource('kamar', AdminKamarController::class);

    // Permintaan Khusus
    Route::resource('permintaan-khusus', AdminPermintaanKhususController::class);

    // Reservasi Management untuk Admin
    Route::prefix('reservasi')->name('reservasi.')->group(function () {
                Route::get('/{id}/registration-card', [ResepsionisReservasiController::class, 'printRegistrationCard'])->name('registration-card');
            Route::get('/{id}/lengkapi-data-tamu', [ResepsionisReservasiController::class, 'lengkapiDataTamu'])->name('lengkapi-data-tamu');
            Route::post('/{id}/update-data-tamu', [ResepsionisReservasiController::class, 'updateDataTamu'])->name('update-data-tamu');
        Route::get('/', [AdminController::class, 'indexReservasi'])->name('index');
        Route::get('/data', [AdminController::class, 'getReservasiData'])->name('data');
        Route::get('/{id}', [AdminController::class, 'showReservasi'])->name('show');
        Route::delete('/{id}', [AdminController::class, 'destroyReservasi'])->name('destroy');

        // Quick Actions
        Route::post('/confirm/{reservasi}', [AdminController::class, 'confirmReservasi'])->name('confirm');
        Route::post('/checkin/{reservasi}', [AdminController::class, 'checkinReservasi'])->name('checkin');
        Route::post('/checkout/{reservasi}', [AdminController::class, 'checkoutReservasi'])->name('checkout');
        Route::post('/cancel/{reservasi}', [AdminController::class, 'cancelReservasi'])->name('cancel');
    });

    // ✅ Pembayaran Admin (Verifikasi)
    Route::prefix('pembayaran')->name('pembayaran.')->controller(AdminController::class)->group(function () {
        Route::get('/', 'indexPembayaran')->name('index');
        Route::get('/{id}', 'showPembayaran')->name('show');
        Route::post('/{id}/verifikasi', 'verifikasiPembayaran')->name('verifikasi');
    });

    // Room Management
    Route::resource('rooms', \App\Http\Controllers\Admin\KamarController::class);
    Route::patch('rooms/{id}/status', [\App\Http\Controllers\Admin\KamarController::class, 'updateStatus'])->name('admin.rooms.status');
    // Pastikan route show, store, update, destroy tersedia (resource sudah cover)

    // Booking Calendar
    Route::get('bookings/calendar', [BookingController::class, 'calendar'])->name('bookings.calendar');
    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('guests/search', [GuestController::class, 'search']);
    Route::get('rooms/available', [BookingController::class, 'availableRooms']);
    Route::post('bookings/{id}/checkin', [BookingController::class, 'checkIn'])->name('bookings.checkin');
    Route::post('bookings/{id}/checkout', [BookingController::class, 'checkOut'])->name('bookings.checkout');

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/financial', [ReportController::class, 'financial'])->name('financial');
        Route::get('/occupancy', [ReportController::class, 'occupancy'])->name('occupancy');
        Route::get('/guests', [ReportController::class, 'guests'])->name('guests');
        Route::get('financial/export', [ReportController::class, 'exportFinancial'])->name('reports.financial.export');
        Route::get('occupancy/export', [ReportController::class, 'exportOccupancy'])->name('reports.occupancy.export');
        Route::get('guests/export', [ReportController::class, 'exportGuests'])->name('reports.guests.export');
        Route::get('invoice/{booking}', [ReportController::class, 'invoicePdf'])->name('reports.invoice.pdf');
    });

    // Settings
    Route::get('settings/hotel', [SettingController::class, 'hotelProfile'])->name('settings.hotel');
    Route::post('settings/hotel', [SettingController::class, 'updateHotelProfile'])->name('settings.hotel.update');
    Route::get('settings/users', [SettingController::class, 'users'])->name('settings.users');
    Route::post('settings/users', [SettingController::class, 'storeUser'])->name('settings.users.store');
    Route::get('settings/rates', [SettingController::class, 'kamarRates'])->name('settings.rates');
    Route::post('settings/rates', [SettingController::class, 'updateKamarRates'])->name('settings.rates.update');
});

/*
|--------------------------------------------------------------------------
| RESEPSIONIS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'auth.resepsionis'])->prefix('resepsionis')->name('resepsionis.')->group(function () {
    Route::get('/dashboard', [ResepsionisDashboardController::class, 'index'])->name('dashboard');

    Route::prefix('reservasi')->name('reservasi.')->group(function () {
        Route::get('/', [ResepsionisReservasiController::class, 'index'])->name('index');
        Route::get('/create', [ResepsionisReservasiController::class, 'create'])->name('create');
        Route::post('/', [ResepsionisReservasiController::class, 'store'])->name('store');
        Route::get('/{id}', [ResepsionisReservasiController::class, 'show'])->name('show');
        Route::get('/{id}/checkin', [ResepsionisReservasiController::class, 'checkinForm'])->name('checkin.form');
        Route::post('/{id}/checkin', [ResepsionisReservasiController::class, 'checkin'])->name('checkin.process');
        Route::post('/{id}/checkin-cepat', [ResepsionisReservasiController::class, 'checkinCepat'])->name('checkin.cepat');
        Route::get('/{id}/checkout', [ResepsionisReservasiController::class, 'checkoutForm'])->name('checkout.form');
        Route::post('/{id}/checkout', [ResepsionisReservasiController::class, 'checkout'])->name('checkout.process');
        Route::get('/{id}/edit', [ResepsionisReservasiController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ResepsionisReservasiController::class, 'update'])->name('update');
        Route::delete('/{id}', [ResepsionisReservasiController::class, 'destroy'])->name('destroy');
    });
});

/*
|--------------------------------------------------------------------------
| OWNER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'auth.owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/laporan-keuangan', [OwnerDashboardController::class, 'financialReport'])->name('laporan-keuangan');
    Route::get('/laporan-occupancy', [OwnerDashboardController::class, 'occupancyReport'])->name('laporan-occupancy');
    Route::get('/staff-management', [OwnerDashboardController::class, 'staffManagement'])->name('staff-management');
    Route::get('/export-report', [OwnerDashboardController::class, 'exportReport'])->name('export-report');
    Route::view('/reservasi', 'owner.reservasi')->name('reservasi');
    Route::get('/reservasi/{id}/detail', [OwnerDashboardController::class, 'getReservasiDetail'])->name('reservasi.detail');
    Route::view('/statistik', 'owner.statistik')->name('statistik');
});

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES - PELANGGAN (Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
    // Public Pages - Bisa diakses tanpa login
    Route::controller(PelangganController::class)->group(function () {
        Route::get('/hotel', 'hotelInfo')->name('hotel');
        Route::get('/hotel-info', 'hotelInfo')->name('hotel-info');
        Route::get('/tentang', 'tentang')->name('tentang');
        Route::get('/kontak', 'kontak')->name('kontak');
    });

    // Kamar - Public (browsing tanpa login)
    Route::get('/kamar', [PelangganKamarController::class, 'listForCustomer'])->name('kamar');
    Route::get('/kamar/{id}', [PelangganKamarController::class, 'showForCustomer'])->name('kamar.show');
});

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES - PELANGGAN (Butuh Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'auth.pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    // Profile Management
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Riwayat & Reservasi (butuh login)
    Route::get('/riwayat', [PelangganController::class, 'riwayat'])->name('riwayat');
    Route::get('/pilih-kamar', [PelangganKamarController::class, 'pilihKamar'])->name('pilih.kamar');
    Route::get('/cari-kamar', [PelangganKamarController::class, 'cariKamar'])->name('kamar.cari');

    // ✅ Reservasi
    Route::prefix('reservasi')->name('reservasi.')->group(function () {
        Route::get('/', [PelangganReservasiController::class, 'index'])->name('index');
        Route::get('/create', [PelangganReservasiController::class, 'create'])->name('create');
        Route::post('/', [PelangganReservasiController::class, 'store'])->name('store');
        Route::post('/cancel/{id}', [PelangganReservasiController::class, 'cancel'])->name('cancel');
        Route::get('/cancel/{id}', [PelangganReservasiController::class, 'cancel'])->name('cancel.get');
        Route::get('/konfirmasi/{id}', [PelangganReservasiController::class, 'konfirmasi'])->name('konfirmasi');
        Route::get('/invoice/{id}', [PelangganReservasiController::class, 'invoice'])->name('invoice');
        Route::get('/{id}/edit', [PelangganReservasiController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PelangganReservasiController::class, 'update'])->name('update');
        Route::delete('/{id}', [PelangganReservasiController::class, 'destroy'])->name('destroy');
        Route::get('/{id}', [PelangganReservasiController::class, 'show'])->name('show');
    });

    // ✅ Pembayaran
    Route::prefix('pembayaran')->name('pembayaran.')->controller(PelangganPembayaranController::class)->group(function () {
        Route::get('/{reservasi_id}/create', 'create')->name('create');
        Route::post('/{reservasi_id}', 'store')->name('store');
        Route::get('/success/{id}', 'success')->name('success');
        Route::get('/{id}/download', 'downloadBukti')->name('downloadBukti');
        Route::get('/{id}', 'show')->name('show');
    });

    // ✅ Permintaan Khusus
    Route::prefix('permintaan-khusus')->name('permintaan-khusus.')->controller(PelangganPermintaanKhususController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}', 'show')->name('show');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');
    });
});

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Tanpa Login)
|--------------------------------------------------------------------------
*/

// ✅ PERBAIKI ROUTE KONTAK - GANTI 'kontak' MENJADI 'pelanggan.kontak'
Route::get('/kontak', function () {
    return view('pelanggan.kontak'); // ← INI YANG DIPERBAIKI
})->name('kontak.public');

// ✅ TAMBAHKAN ROUTE TENTANG YANG BISA DIAKSES TANPA LOGIN
Route::get('/tentang', function () {
    return view('pelanggan.tentang');
})->name('tentang.public');

Route::controller(PelangganKamarController::class)->group(function () {
    Route::get('/kamar', 'listPublic')->name('public.kamar');
    Route::get('/kamar/{id}', 'showPublic')->name('public.kamar.show');
});

// Route untuk halaman daftar hotel
Route::get('/hotels', function() {
    $hotels = [
        (object)[
            'id' => 1,
            'nama' => 'Hotel Grand Plaza',
            'lokasi' => 'Jl. Sudirman No. 123, Jakarta',
            'rating' => 4.8,
            'foto_url' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80'
        ],
        (object)[
            'id' => 2,
            'nama' => 'Hotel Augusta',
            'lokasi' => 'Jl. Merdeka No. 45, Bandung',
            'rating' => 4.5,
            'foto_url' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80'
        ],
        (object)[
            'id' => 3,
            'nama' => 'Hotel Santika',
            'lokasi' => 'Jl. Malioboro No. 10, Yogyakarta',
            'rating' => 4.7,
            'foto_url' => 'https://images.unsplash.com/photo-1519125323398-675f0ddb6308?auto=format&fit=crop&w=600&q=80'
        ],
    ];
    return view('hotels', compact('hotels'));
});

// Route detail hotel
Route::get('/hotel/{id}', [HotelController::class, 'show'])->name('hotel.detail');

/*
|--------------------------------------------------------------------------
| RECEPTIONIST API ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__.'/receptionist-api.php';

/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'admin'       => redirect()->route('admin.dashboard'),
            'resepsionis' => redirect()->route('resepsionis.dashboard'),
            'owner'       => redirect()->route('owner.dashboard'),
            'pelanggan'   => redirect()->route('pelanggan.kamar'),
            default       => redirect()->route('login'),
        };
    }
    return redirect()->route('home');
});

// Route setelah login
Route::get('/home', function () {
    return redirect()->route('home');
});
