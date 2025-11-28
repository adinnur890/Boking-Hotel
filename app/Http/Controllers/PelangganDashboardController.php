<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PelangganDashboardController extends Controller
{
    // Dashboard pelanggan dinonaktifkan, arahkan ke profil
    public function index()
    {
        return redirect('/pelanggan/profile');
    }
}
