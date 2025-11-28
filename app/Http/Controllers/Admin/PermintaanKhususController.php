<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermintaanKhusus;
use App\Models\User;
use Illuminate\Http\Request;

class PermintaanKhususController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $permintaanKhusus = PermintaanKhusus::with(['user', 'resepsionis'])->latest()->get();
        return view('admin.permintaan-khusus.index', compact('permintaanKhusus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pelanggans = User::where('role', 'pelanggan')->get();
        $resepsionis = User::where('role', 'resepsionis')->get();

        return view('admin.permintaan-khusus.create', compact('pelanggans', 'resepsionis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'resepsionis_id' => 'required|exists:users,id',
            'deskripsi' => 'required|string',
            'status' => 'required|in:pending,diproses,selesai,ditolak'
        ]);

        PermintaanKhusus::create([
            'user_id' => $request->user_id,
            'resepsionis_id' => $request->resepsionis_id,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status
        ]);

        return redirect()->route('admin.permintaan-khusus.index')
            ->with('success', 'Permintaan khusus berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PermintaanKhusus $permintaanKhusus)
    {
        $permintaanKhusus->load(['user', 'resepsionis']);
        return view('admin.permintaan-khusus.show', compact('permintaanKhusus'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PermintaanKhusus $permintaanKhusus)
    {
        $pelanggans = User::where('role', 'pelanggan')->get();
        $resepsionis = User::where('role', 'resepsionis')->get();

        return view('admin.permintaan-khusus.edit', compact('permintaanKhusus', 'pelanggans', 'resepsionis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PermintaanKhusus $permintaanKhusus)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'resepsionis_id' => 'required|exists:users,id',
            'deskripsi' => 'required|string',
            'status' => 'required|in:pending,diproses,selesai,ditolak'
        ]);

        $permintaanKhusus->update([
            'user_id' => $request->user_id,
            'resepsionis_id' => $request->resepsionis_id,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status
        ]);

        return redirect()->route('admin.permintaan-khusus.index')
            ->with('success', 'Permintaan khusus berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PermintaanKhusus $permintaanKhusus)
    {
        $permintaanKhusus->delete();

        return redirect()->route('admin.permintaan-khusus.index')
            ->with('success', 'Permintaan khusus berhasil dihapus.');
    }

    /**
     * Update status permintaan khusus
     */
    public function updateStatus(Request $request, PermintaanKhusus $permintaanKhusus)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai,ditolak'
        ]);

        $permintaanKhusus->update(['status' => $request->status]);

        return back()->with('success', 'Status permintaan berhasil diperbarui.');
    }
}
